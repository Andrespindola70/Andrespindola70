#!/usr/bin/env python3
"""Desenha os ícones 3D do site da ALES (Blender como módulo Python: pip install bpy pillow).

    python ferramentas/renderizar_icones.py PASTA_SAIDA [nome ...] [--rapido]

Sai um .webp com transparência por ícone. Os três botões da página principal saem também
animados (-anim.webp). Sem nomes, desenha todos. --rapido serve para conferir a forma.
"""
import math
import os
import sys
import tempfile

import bpy  # tem de vir antes do bmesh
import bmesh
from mathutils import Matrix, Vector
from PIL import Image, ImageDraw, ImageFilter

PI = math.pi


# ---------------------------------------------------------------- materiais
class M:
    pass


def material(cor, rugoso=0.3, metal=0.0, verniz=0.0, luz=None, forca=0.0):
    m = bpy.data.materials.new('m')
    m.use_nodes = True
    b = m.node_tree.nodes.get('Principled BSDF')
    for nome, valor in (('Base Color', (*cor, 1)), ('Roughness', rugoso), ('Metallic', metal),
                        ('Coat Weight', verniz), ('Coat Roughness', 0.04)):
        b.inputs[nome].default_value = valor
    if luz:
        b.inputs['Emission Color'].default_value = (*luz, 1)
        b.inputs['Emission Strength'].default_value = forca
    return m


def materiais():
    M.branco = material((0.80, 0.80, 0.79), 0.24, 0.0, 0.6)
    M.prata = material((0.66, 0.68, 0.72), 0.2, 1.0)
    M.grafite = material((0.022, 0.023, 0.028), 0.22, 0.25, 0.7)
    M.vidro = material((0.012, 0.02, 0.034), 0.03, 0.55, 1.0)
    M.borracha = material((0.009, 0.009, 0.01), 0.5)
    M.azul = material((0.03, 0.11, 0.95), 0.26, 0.0, 0.5)
    M.vermelho = material((0.5, 0.006, 0.006), 0.18, 0.0, 0.8, luz=(1, 0.02, 0.02), forca=0.35)
    M.farol = material((1, 0.95, 0.82), 0.2, 0.0, 0.0, luz=(1, 0.93, 0.75), forca=3.5)
    M.janela = material((0.9, 0.7, 0.4), 0.2, 0.0, 0.5, luz=(1, 0.72, 0.38), forca=0.9)
    M.ecra = material((0.004, 0.012, 0.05), 0.04, 0.0, 1.0, luz=(0.12, 0.3, 1.0), forca=0.4)


# ---------------------------------------------------------------- formas
def ligar(o, mat=None):
    bpy.context.collection.objects.link(o)
    if mat:
        o.data.materials.append(mat)
    return o


def suavizar(o):
    for p in o.data.polygons:
        p.use_smooth = True


def bisel(o, raio, seg=5, angulo=None):
    mod = o.modifiers.new('bisel', 'BEVEL')
    mod.width = raio
    mod.segments = seg
    mod.limit_method = 'ANGLE' if angulo else 'NONE'
    if angulo:
        mod.angle_limit = math.radians(angulo)
    mod.harden_normals = True


def malha(nome, verts, faces, mat, liso=True):
    me = bpy.data.meshes.new(nome)
    me.from_pydata(verts, [], faces)
    bm = bmesh.new()
    bm.from_mesh(me)
    bmesh.ops.remove_doubles(bm, verts=bm.verts, dist=1e-5)
    bmesh.ops.recalc_face_normals(bm, faces=bm.faces)
    bm.to_mesh(me)
    bm.free()
    o = ligar(bpy.data.objects.new(nome, me), mat)
    if liso:
        suavizar(o)
    return o


def caixa(dim, pos, mat, raio=0.04, rot=(0, 0, 0)):
    x, y, z = (d / 2 for d in dim)
    v = [(-x, -y, -z), (x, -y, -z), (x, y, -z), (-x, y, -z), (-x, -y, z), (x, -y, z), (x, y, z), (-x, y, z)]
    f = [(0, 3, 2, 1), (4, 5, 6, 7), (0, 1, 5, 4), (1, 2, 6, 5), (2, 3, 7, 6), (3, 0, 4, 7)]
    o = malha('caixa', v, f, mat)
    if raio:
        bisel(o, min(raio, min(dim) * 0.48), 6)
    o.location, o.rotation_euler = pos, rot
    return o


def perfil(pontos, esp, mat, raio=0.05, y=0.0):
    """Polígono (x, z) visto de frente, com espessura em Y e arestas arredondadas."""
    n = len(pontos)
    v = [(x, y - esp / 2, z) for x, z in pontos] + [(x, y + esp / 2, z) for x, z in pontos]
    f = [tuple(range(n)), tuple(range(2 * n - 1, n - 1, -1))]
    f += [(i, i + n, (i + 1) % n + n, (i + 1) % n) for i in range(n)]
    o = malha('perfil', v, f, mat)
    if raio:
        bisel(o, raio, 5, 28)
    return o


def chato(contornos, meia, raio, mat, pos=(0, 0, 0), rot=(0, 0, 0), res=6):
    """Forma desenhada em (x, z) com bordas bem redondas. O 1.º contorno é o de fora, os outros são furos."""
    cu = bpy.data.curves.new('forma', 'CURVE')
    cu.dimensions, cu.fill_mode = '2D', 'BOTH'
    cu.extrude, cu.bevel_depth, cu.bevel_resolution, cu.offset = meia, raio, res, -raio
    for pontos in contornos:
        s = cu.splines.new('POLY')
        s.points.add(len(pontos) - 1)
        for i, (x, z) in enumerate(pontos):
            s.points[i].co = (x, z, 0, 1)
        s.use_cyclic_u = True
    o = ligar(bpy.data.objects.new('forma', cu), mat)
    o.location, o.rotation_euler = pos, (PI / 2 + rot[0], rot[1], rot[2])
    return o


def bola(raio, pos, mat, escala=(1, 1, 1), rot=(0, 0, 0)):
    bpy.ops.mesh.primitive_uv_sphere_add(segments=64, ring_count=32, radius=raio, location=pos, rotation=rot)
    o = bpy.context.object
    o.scale = escala
    o.data.materials.append(mat)
    suavizar(o)
    return o


def cilindro(raio, alt, pos, mat, eixo='Z', borda=0.02, raio2=None):
    rot = {'X': (0, PI / 2, 0), 'Y': (PI / 2, 0, 0), 'Z': (0, 0, 0)}[eixo]
    if raio2 is None:
        bpy.ops.mesh.primitive_cylinder_add(vertices=64, radius=raio, depth=alt, location=pos, rotation=rot)
    else:
        bpy.ops.mesh.primitive_cone_add(vertices=64, radius1=raio, radius2=raio2, depth=alt, location=pos, rotation=rot)
    o = bpy.context.object
    o.data.materials.append(mat)
    suavizar(o)
    if borda:
        bisel(o, min(borda, alt * 0.45, raio * 0.6), 5, 40)
    return o


def anel(raio, grossura, pos, mat, eixo='Z', escala=(1, 1, 1)):
    rot = {'X': (0, PI / 2, 0), 'Y': (PI / 2, 0, 0), 'Z': (0, 0, 0)}[eixo]
    bpy.ops.mesh.primitive_torus_add(major_radius=raio, minor_radius=grossura, major_segments=96,
                                     minor_segments=32, location=pos, rotation=rot)
    o = bpy.context.object
    o.scale = escala
    o.data.materials.append(mat)
    suavizar(o)
    return o


def tubo(pontos, raio, mat, curvo=False, pontas=True):
    cu = bpy.data.curves.new('tubo', 'CURVE')
    cu.dimensions, cu.bevel_depth, cu.bevel_resolution, cu.use_fill_caps = '3D', raio, 8, True
    if curvo:
        s = cu.splines.new('BEZIER')
        s.bezier_points.add(len(pontos) - 1)
        for i, p in enumerate(pontos):
            bp = s.bezier_points[i]
            bp.co = p
            bp.handle_left_type = bp.handle_right_type = 'AUTO'
    else:
        s = cu.splines.new('POLY')
        s.points.add(len(pontos) - 1)
        for i, p in enumerate(pontos):
            s.points[i].co = (*p, 1)
    o = ligar(bpy.data.objects.new('tubo', cu), mat)
    if pontas:
        for p in ([pontos[0], pontos[-1]] if curvo else pontos):
            bola(raio, p, mat)
    return o


def torneado(perfil_xr, mat, eixo='Z', pos=(0, 0, 0), lados=64):
    """Peça de torno: lista de (altura, raio) rodada à volta do eixo."""
    v, f = [], []
    for h, r in perfil_xr:
        for i in range(lados):
            a = 2 * PI * i / lados
            c, s = math.cos(a) * r, math.sin(a) * r
            v.append((h, c, s) if eixo == 'X' else (c, s, h))
    for j in range(len(perfil_xr) - 1):
        for i in range(lados):
            a, b = j * lados + i, j * lados + (i + 1) % lados
            f.append((a, b, b + lados, a + lados))
    f.append(tuple(range(lados - 1, -1, -1)))
    f.append(tuple(range((len(perfil_xr) - 1) * lados, len(perfil_xr) * lados)))
    o = malha('torno', v, f, mat)
    o.location = pos
    bisel(o, 0.015, 3, 40)
    return o


def bez(p0, p1, p2, p3, n=24):
    saida = []
    for i in range(n + 1):
        t = i / n
        u = 1 - t
        saida.append(tuple(u ** 3 * a + 3 * u * u * t * b + 3 * u * t * t * c + t ** 3 * d
                           for a, b, c, d in zip(p0, p1, p2, p3)))
    return saida


def texto(letra, tam, mat, pos, esp=0.02):
    cu = bpy.data.curves.new('letra', 'FONT')
    cu.body, cu.size, cu.extrude, cu.bevel_depth = letra, tam, esp, 0.006
    cu.align_x, cu.align_y = 'CENTER', 'CENTER'
    o = ligar(bpy.data.objects.new('letra', cu), mat)
    o.location, o.rotation_euler = pos, (PI / 2, 0, 0)
    return o


def agrupar(objs, pos=(0, 0, 0), escala=1.0, rot=(0, 0, 0)):
    """Junta peças num vazio para as mover juntas."""
    pai = bpy.data.objects.new('grupo', None)
    bpy.context.collection.objects.link(pai)
    for o in objs:
        o.parent = pai
    pai.location, pai.scale, pai.rotation_euler = pos, (escala,) * 3, rot
    return pai


def novos(fn, *args):
    antes = set(bpy.context.scene.objects)
    fn(*args)
    return [o for o in bpy.context.scene.objects if o not in antes and o.parent is None]


# ---------------------------------------------------------------- ícones
def contorno_escudo(k=1.0):
    d = bez((0, 1.16), (0.3, 0.98), (0.62, 0.9), (0.96, 0.88), 14)
    d += bez((0.96, 0.88), (1.02, 0.02), (0.78, -0.72), (0, -1.18), 36)[1:]
    e = [(-x, z) for x, z in reversed(d[1:-1])]
    return [(x * k, z * k) for x, z in d + e]


def escudo():
    chato([contorno_escudo(), contorno_escudo(0.78)[::-1]], 0.11, 0.075, M.prata)
    face = material((0.80, 0.80, 0.79), 0.24, 0.0, 0.6, luz=(0.8, 0.8, 0.79), forca=0.16)
    chato([contorno_escudo(0.81)], 0.06, 0.04, face, (0, 0.01, 0))
    visto = [(-0.50, 0.08), (-0.28, 0.30), (-0.11, 0.13), (0.34, 0.56), (0.57, 0.34), (-0.11, -0.33)]
    chato([visto], 0.07, 0.06, M.grafite, (0, -0.13, 0))


def roda(x, z, y, raio, giro=0.0, jante=True):
    lado = -1 if y < 0 else 1
    cilindro(raio, raio * 0.66, (x, y, z), M.borracha, 'Y', raio * 0.26)
    if jante:
        cilindro(raio * 0.64, 0.05, (x, y + lado * raio * 0.32, z), M.prata, 'Y', 0.015)
        for k in range(5):
            a = giro + k * 2 * PI / 5
            caixa((raio * 0.12, 0.02, raio * 0.42), (x + math.sin(a) * raio * 0.33, y + lado * (raio * 0.32 + 0.03), z + math.cos(a) * raio * 0.33),
                  M.grafite, 0.008, (0, a, 0))
        cilindro(raio * 0.13, 0.04, (x, y + lado * (raio * 0.32 + 0.042), z), M.prata, 'Y', 0.012)


def arco(x, z, r, n=14):
    return [(x + r * math.cos(PI * i / n), z + r * math.sin(PI * i / n)) for i in range(n + 1)]


L = 1.15  # comprimento do carro


def carro(giro=0.0):
    chao = 0.25
    corpo = bez((-1.38, 0.34), (-1.42, 0.60), (-1.22, 0.68), (-0.82, 0.76), 14)
    corpo += bez((-0.82, 0.76), (-0.2, 0.85), (0.7, 0.86), (1.20, 0.87), 14)[1:]
    corpo += bez((1.20, 0.87), (1.38, 0.86), (1.40, 0.62), (1.38, 0.40), 8)[1:]
    corpo = [(x * L, z) for x, z in corpo]
    corpo += [(1.32 * L, chao)] + arco(0.86 * L, chao, 0.35) + arco(-0.86 * L, chao, 0.35) + [(-1.30 * L, chao)]
    perfil(corpo, 1.14, M.branco, 0.13)
    vidros = bez((-0.78, 0.80), (-0.42, 1.10), (-0.14, 1.26), (0.30, 1.26), 16)
    vidros += bez((0.30, 1.26), (0.74, 1.24), (1.00, 1.06), (1.20, 0.84), 16)[1:]
    vidros = [(x * L, z) for x, z in vidros]
    perfil(vidros + [(1.10 * L, 0.78), (-0.70 * L, 0.78)], 0.98, M.vidro, 0.17)
    for y in (-0.47, 0.47):
        tubo([(x * 0.995, y * 0.93, z + 0.008) for x, z in vidros], 0.024, M.branco, pontas=False)
        tubo([(0.22 * L, y * 1.055, 0.83), (0.20 * L, y * 0.98, 1.22)], 0.028, M.grafite, pontas=False)
        caixa((0.16, 0.13, 0.09), (-0.62 * L, y * 1.40, 0.90), M.branco, 0.04)
        caixa((0.05, 0.1, 0.03), (-0.62 * L, y * 1.24, 0.86), M.grafite, 0.012)
        for x in (-0.12, 0.62):
            caixa((0.16, 0.02, 0.028), (x * L, y * 1.215, 0.71), M.prata, 0.01)
    caixa((0.98 * L, 1.17, 0.11), (0, 0, chao + 0.02), M.grafite, 0.045)
    for x in (-0.86 * L, 0.86 * L):
        for y in (-0.52, 0.52):
            roda(x, 0.28, y, 0.29, giro)
    for y in (-0.36, 0.36):
        caixa((0.06, 0.32, 0.05), (-1.362 * L, y, 0.575), M.farol, 0.022, (0, math.radians(20), math.radians(-10 if y > 0 else 10)))
        caixa((0.06, 0.30, 0.055), (1.372 * L, y * 1.05, 0.73), M.vermelho, 0.022)
    caixa((0.07, 0.66, 0.10), (-1.36 * L, 0, 0.38), M.grafite, 0.03)


def classico():
    corpo = bez((-1.22, 0.42), (-1.30, 0.80), (-0.86, 0.80), (-0.46, 0.80), 14)
    corpo += bez((-0.46, 0.80), (0.2, 0.82), (1.18, 0.92), (1.26, 0.40), 20)[1:]
    perfil(corpo + [(0.9, 0.32), (-0.9, 0.32)], 0.84, M.branco, 0.2)
    teto = bez((-0.50, 0.76), (-0.30, 1.26), (-0.10, 1.42), (0.20, 1.40), 16)
    teto += bez((0.20, 1.40), (0.66, 1.36), (0.92, 1.06), (1.06, 0.74), 16)[1:]
    perfil(teto, 0.76, M.branco, 0.17)
    perfil([(-0.34, 0.86), (-0.16, 1.18), (0.02, 1.27), (0.16, 1.27), (0.16, 0.86)], 0.80, M.vidro, 0.05)
    perfil([(0.26, 0.86), (0.26, 1.27), (0.52, 1.20), (0.72, 1.02), (0.80, 0.86)], 0.80, M.vidro, 0.05)
    for y in (-0.47, 0.47):
        for x in (-0.78, 0.80):
            fora = arco(x, 0.30, 0.45, 24)
            dentro = arco(x, 0.30, 0.32, 24)[::-1]
            chato([fora + dentro], 0.09, 0.06, M.grafite, (0, y, 0))
            roda(x, 0.29, y, 0.28, 0.0, False)
            lado = -1 if y < 0 else 1
            anel(0.175, 0.028, (x, y + lado * 0.095, 0.29), M.branco, 'Y')
            bola(0.11, (x, y + lado * 0.085, 0.29), M.prata, (1, 0.45, 1))
        caixa((0.72, 0.2, 0.06), (0.01, y, 0.28), M.grafite, 0.028)
        anel(0.115, 0.028, (-1.12, y * 0.82, 0.73), M.prata, 'X')
        bola(0.10, (-1.11, y * 0.82, 0.73), M.farol, (0.55, 1, 1))
    for x in (-1.34, 1.34):
        tubo([(x, -0.52, 0.34), (x, 0.52, 0.34)], 0.045, M.prata)


def moto():
    for x in (-0.84, 0.84):
        anel(0.36, 0.105, (x, 0, 0.45), M.borracha, 'Y')
        anel(0.255, 0.028, (x, 0, 0.45), M.prata, 'Y')
        cilindro(0.075, 0.2, (x, 0, 0.45), M.prata, 'Y')
        for k in range(10):
            a = k * PI / 5
            tubo([(x, 0, 0.45), (x + 0.25 * math.cos(a), 0, 0.45 + 0.25 * math.sin(a))], 0.011, M.prata, pontas=False)
    tubo([(0.84, -0.09, 0.45), (0.26, -0.09, 0.62), (-0.36, -0.05, 0.98)], 0.04, M.grafite)
    tubo([(-0.38, 0, 0.94), (-0.20, 0, 0.42), (0.22, 0, 0.40), (0.44, 0, 0.80), (0.80, 0, 0.86)], 0.042, M.grafite)
    caixa((0.46, 0.34, 0.32), (0.02, 0, 0.50), M.prata, 0.09)
    for k in range(4):
        caixa((0.34, 0.37, 0.026), (-0.04, 0, 0.56 + k * 0.055), M.grafite, 0.01, (0, math.radians(-10), 0))
    cilindro(0.12, 0.38, (0.05, 0, 0.42), M.prata, 'Y', 0.04)
    bola(0.34, (-0.07, 0, 0.93), M.branco, (1.22, 0.70, 0.66), (0, math.radians(-6), 0))
    caixa((0.66, 0.28, 0.13), (0.44, 0, 0.92), M.borracha, 0.06, (0, math.radians(4), 0))
    perfil([(0.62, 0.84), (1.12, 1.04), (1.08, 0.90), (0.78, 0.76)], 0.26, M.branco, 0.08)
    caixa((0.05, 0.14, 0.07), (1.12, 0, 0.99), M.vermelho, 0.02)
    for y in (-0.12, 0.12):
        tubo([(-0.84, y, 0.45), (-0.50, y, 1.10)], 0.035, M.prata)
    tubo([(-0.40, -0.34, 1.20), (-0.50, -0.12, 1.15), (-0.50, 0.12, 1.15), (-0.40, 0.34, 1.20)], 0.028, M.grafite, curvo=True)
    for y in (-0.36, 0.36):
        cilindro(0.045, 0.14, (-0.39, y, 1.20), M.borracha, 'Y')
    bola(0.15, (-0.64, 0, 1.00), M.branco, (1, 1, 1))
    bola(0.11, (-0.75, 0, 1.00), M.farol, (0.45, 1, 1))
    chato([arco(-0.84, 0.45, 0.58, 24)[5:19] + arco(-0.84, 0.45, 0.49, 24)[5:19][::-1]], 0.10, 0.035, M.branco)
    tubo([(0.0, -0.22, 0.36), (0.45, -0.24, 0.30), (1.12, -0.24, 0.50)], 0.062, M.prata, curvo=True)


def bicicleta():
    for x in (-0.82, 0.82):
        anel(0.50, 0.045, (x, 0, 0.55), M.borracha, 'Y')
        anel(0.445, 0.022, (x, 0, 0.55), M.prata, 'Y')
        cilindro(0.05, 0.16, (x, 0, 0.55), M.prata, 'Y')
        for k in range(16):
            a = k * PI / 8
            tubo([(x, 0, 0.55), (x + 0.44 * math.cos(a), 0, 0.55 + 0.44 * math.sin(a))], 0.0065, M.prata, pontas=False)
    a, b, s, h, hb, f = (0.82, 0, 0.55), (0.06, 0, 0.50), (0.30, 0, 1.22), (-0.50, 0, 1.24), (-0.57, 0, 1.04), (-0.82, 0, 0.55)
    for p, q in ((a, b), (b, s), (s, a), (b, hb), (s, h), (h, hb), (hb, f)):
        tubo([p, q], 0.042, M.branco)
    tubo([s, (0.34, 0, 1.34)], 0.028, M.prata)
    caixa((0.34, 0.14, 0.07), (0.36, 0, 1.38), M.borracha, 0.032)
    tubo([h, (-0.53, 0, 1.40), (-0.68, 0, 1.42)], 0.028, M.prata)
    tubo([(-0.68, -0.27, 1.42), (-0.68, 0.27, 1.42)], 0.028, M.grafite)
    anel(0.15, 0.026, b, M.prata, 'Y')
    tubo([(0.06, -0.09, 0.50), (-0.12, -0.11, 0.30)], 0.022, M.prata)
    tubo([(0.06, 0.09, 0.50), (0.24, 0.11, 0.70)], 0.022, M.prata)
    for p in ((-0.12, -0.18, 0.30), (0.24, 0.18, 0.70)):
        caixa((0.17, 0.10, 0.045), p, M.grafite, 0.018)


def casa():
    caixa((2.25, 1.65, 0.10), (0, 0, 0.0), M.prata, 0.045)
    caixa((1.70, 1.20, 1.02), (0, 0, 0.56), M.branco, 0.06)
    perfil([(-0.86, 1.04), (0, 1.66), (0.86, 1.04)], 1.18, M.branco, 0.02)
    perfil([(-1.09, 0.98), (0, 1.78), (1.09, 0.98), (0.99, 0.86), (0, 1.585), (-0.99, 0.86)], 1.46, M.grafite, 0.045)
    caixa((0.24, 0.24, 0.55), (0.56, 0.12, 1.55), M.grafite, 0.035)
    caixa((0.31, 0.31, 0.07), (0.56, 0.12, 1.84), M.prata, 0.025)
    caixa((0.44, 0.05, 0.72), (-0.40, -0.605, 0.42), M.prata, 0.02)
    caixa((0.36, 0.06, 0.66), (-0.40, -0.625, 0.40), M.grafite, 0.025)
    bola(0.032, (-0.29, -0.67, 0.40), M.prata)
    caixa((0.62, 0.05, 0.50), (0.38, -0.605, 0.62), M.prata, 0.02)
    caixa((0.53, 0.06, 0.41), (0.38, -0.622, 0.62), M.janela, 0.012)
    caixa((0.035, 0.07, 0.42), (0.38, -0.632, 0.62), M.branco, 0.008)
    caixa((0.54, 0.07, 0.035), (0.38, -0.632, 0.62), M.branco, 0.008)
    anel(0.16, 0.035, (0, -0.60, 1.20), M.prata, 'Y')
    cilindro(0.15, 0.04, (0, -0.59, 1.20), M.janela, 'Y', 0.008)
    for x in (-0.98, 0.98):
        for dz, r in ((0.17, 0.15), (0.34, 0.10)):
            bola(r, (x, -0.55, dz), M.grafite)


def condominio():
    caixa((2.3, 1.45, 0.10), (0.1, 0, 0.0), M.prata, 0.045)
    for (cx, larg, fundo, alt, mat, cols, andares) in ((-0.38, 0.92, 0.80, 2.05, M.branco, 3, 5), (0.62, 0.82, 0.76, 1.42, M.grafite, 3, 3)):
        caixa((larg, fundo, alt), (cx, 0, alt / 2 + 0.05), mat, 0.055)
        caixa((larg + 0.08, fundo + 0.08, 0.08), (cx, 0, alt + 0.09), M.prata, 0.03)
        caixa((0.3, 0.3, 0.16), (cx - 0.12, 0.1, alt + 0.2), M.grafite if mat is M.branco else M.branco, 0.04)
        for i in range(cols):
            for j in range(andares):
                luz = M.janela if (i * 7 + j * 5 + cols + andares) % 4 == 0 else M.vidro
                x = cx - larg / 2 + larg * (i + 0.5) / cols
                z = 0.62 + j * (alt - 0.66) / max(1, andares - 1) * 0.92
                caixa((larg / cols * 0.6, 0.04, 0.22), (x, -fundo / 2 - 0.005, z), luz, 0.012)
                if i == cols - 1:
                    for k in range(2):
                        caixa((0.04, 0.2, 0.22), (cx + larg / 2 + 0.005, -0.16 + k * 0.32, z), M.vidro, 0.012)
        caixa((0.3, 0.06, 0.36), (cx, -fundo / 2 - 0.005, 0.24), M.prata, 0.015)
        caixa((0.22, 0.07, 0.31), (cx, -fundo / 2 - 0.012, 0.215), M.vidro, 0.012)


def cruz(k=1.0, a=0.34, b=0.98):
    return [(x * k, z * k) for x, z in ((-a, b), (a, b), (a, a), (b, a), (b, -a), (a, -a), (a, -b), (-a, -b), (-a, -a), (-b, -a), (-b, a), (-a, a))][::-1]


def saude():
    chato([cruz()], 0.13, 0.13, M.branco)
    tubo([(-0.80, -0.285, 0.0), (-0.34, -0.285, 0.0), (-0.20, -0.285, 0.24), (0.02, -0.285, -0.30),
          (0.20, -0.285, 0.17), (0.32, -0.285, 0.0), (0.80, -0.285, 0.0)], 0.042, M.grafite)


def coracao(k, prof, mat, pos, rot=(0, 0, 0)):
    n, m = 96, 36
    v, f = [], []
    for j in range(m + 1):
        phi = -PI / 2 + PI * j / m
        encolhe = max(0.0, math.cos(phi)) ** 0.62
        for i in range(n):
            t = 2 * PI * i / n
            x = 16 * math.sin(t) ** 3 / 16
            z = (13 * math.cos(t) - 5 * math.cos(2 * t) - 2 * math.cos(3 * t) - math.cos(4 * t)) / 16
            v.append((x * encolhe * k, prof * math.sin(phi) * k, ((z + 0.12) * encolhe - 0.12) * k))
    for j in range(m):
        for i in range(n):
            a, b = j * n + i, j * n + (i + 1) % n
            f.append((a, b, b + n, a + n))
    o = malha('coracao', v, f, mat)
    o.location, o.rotation_euler = pos, rot
    return o


def vida():
    coracao(1.1, 0.42, M.branco, (0, 0, 0))
    coracao(0.46, 0.45, M.prata, (0.78, -0.52, -0.62), (0, math.radians(14), 0))


def acidentes():
    caixa((1.90, 0.70, 1.28), (0, 0, 0.66), M.branco, 0.2)
    caixa((1.92, 0.72, 0.045), (0, 0, 0.98), M.prata, 0.012)
    tubo([(-0.40, 0, 1.30), (-0.36, 0, 1.55), (0, 0, 1.60), (0.36, 0, 1.55), (0.40, 0, 1.30)], 0.07, M.grafite, curvo=True)
    for x in (-0.58, 0.58):
        caixa((0.20, 0.07, 0.24), (x, -0.355, 0.98), M.prata, 0.025)
    chato([cruz(0.36)], 0.035, 0.035, M.grafite, (0, -0.37, 0.52))


def trabalho():
    v, f, n, m = [], [], 72, 20
    for j in range(m + 1):
        a = (PI / 2) * j / m
        for i in range(n):
            t = 2 * PI * i / n
            v.append((0.86 * math.cos(a) * math.cos(t), 0.98 * math.cos(a) * math.sin(t), 0.82 * math.sin(a)))
    for j in range(m):
        for i in range(n):
            p, q = j * n + i, j * n + (i + 1) % n
            f.append((p, q, q + n, p + n))
    malha('casco', v, f, M.branco)
    anel(0.90, 0.075, (0, -0.04, 0.02), M.branco, escala=(1.02, 1.17, 0.8))
    anel(0.872, 0.038, (0, 0, 0.17), M.grafite, escala=(0.99, 1.125, 1))
    for x, r, g in ((0, 1.0, 0.085), (-0.36, 0.915, 0.04), (0.36, 0.915, 0.04)):
        pontos = [(x, 0.985 * r * math.cos(PI * i / 24), 0.825 * r * math.sin(PI * i / 24)) for i in range(4, 21)]
        tubo(pontos, g, M.branco, curvo=True)
    cilindro(0.14, 0.05, (0, -0.945, 0.36), M.prata, 'Y', 0.02)


def animais():
    cilindro(1.14, 0.26, (0, 0.14, 0), M.grafite, 'Y', 0.12)
    anel(1.02, 0.028, (0, -0.0, 0), M.prata, 'Y')
    almofada = bez((0, 0.12), (0.34, 0.14), (0.66, -0.52), (0.40, -0.66), 20)
    almofada += bez((0.40, -0.66), (0.22, -0.76), (0.14, -0.56), (0, -0.56), 10)[1:]
    almofada += [(-x, z) for x, z in reversed(almofada[1:-1])]
    chato([almofada], 0.04, 0.12, M.branco, (0, -0.1, 0))
    for x, z, g, t in ((-0.60, 0.08, -34, 0.9), (-0.25, 0.48, -12, 1.0), (0.25, 0.48, 12, 1.0), (0.60, 0.08, 34, 0.9)):
        bola(0.215 * t, (x, -0.06, z), M.branco, (0.86, 0.66, 1.12), (0, math.radians(g), 0))


def viagem():
    pecas = []

    def aviao():
        torneado([(-1.34, 0.01), (-1.30, 0.09), (-1.16, 0.17), (-0.95, 0.215), (0.45, 0.215), (0.95, 0.14), (1.36, 0.04)], M.branco, 'X')
        for s in (-1, 1):
            v = [(-0.30, s * 0.16), (0.24, s * 1.34), (0.50, s * 1.34), (0.34, s * 0.16)]
            n = len(v)
            pts = [(x, y, -0.07) for x, y in v] + [(x, y, 0.0) for x, y in v]
            faces = [tuple(range(n)), tuple(range(2 * n - 1, n - 1, -1))] + [(i, i + n, (i + 1) % n + n, (i + 1) % n) for i in range(n)]
            bisel(malha('asa', pts, faces, M.prata), 0.025, 4, 30)
            v = [(0.88, s * 0.08), (1.18, s * 0.55), (1.34, s * 0.55), (1.26, s * 0.06)]
            pts = [(x, y, 0.0) for x, y in v] + [(x, y, 0.05) for x, y in v]
            bisel(malha('leme', pts, faces, M.prata), 0.018, 3, 30)
            cilindro(0.115, 0.42, (0.02, s * 0.56, -0.19), M.grafite, 'X', 0.05)
            anel(0.095, 0.025, (-0.20, s * 0.56, -0.19), M.prata, 'X')
            for k in range(9):
                bola(0.032, (-0.68 + k * 0.13, s * 0.212, 0.055), M.vidro, (1, 0.5, 1.2))
        perfil([(0.72, 0.12), (1.10, 0.80), (1.34, 0.80), (1.28, 0.06)], 0.07, M.grafite, 0.025)
        bola(0.15, (-1.05, 0, 0.11), M.vidro, (1.1, 1.0, 0.6), (0, math.radians(-20), 0))

    pecas = novos(aviao)
    agrupar(pecas, (0, 0, 0.9), 1.0, (math.radians(30), math.radians(12), math.radians(50)))


def barco():
    est, seg, v, f = 40, 24, [], []
    for i in range(est + 1):
        x = -1.05 + 2.4 * i / est
        u = (x + 1.05) / 2.4
        larg = 0.46 * (1 - max(0.0, (u - 0.35) / 0.65) ** 2.2) * (0.78 + 0.22 * min(1.0, u / 0.35))
        fundo = 0.40 * (1 - 0.55 * max(0.0, (u - 0.6) / 0.4) ** 2)
        for j in range(seg + 1):
            a = PI * j / seg
            v.append((x, larg * math.cos(a), 0.45 - fundo * math.sin(a) ** 0.8))
    n = seg + 1
    for i in range(est):
        for j in range(seg):
            p = i * n + j
            f.append((p, p + 1, p + n + 1, p + n))
        f.append((i * n + seg, i * n, (i + 1) * n, (i + 1) * n + seg))
    f.append(tuple(range(n)))
    malha('casco', v, f, M.branco, liso=False)
    casco = bpy.context.scene.objects[-1]
    for p in casco.data.polygons:
        p.use_smooth = abs(p.normal.z) < 0.9
    for s in (-1, 1):
        tubo([(v[i * n + (0 if s > 0 else seg)]) for i in range(0, est + 1, 2)], 0.034, M.prata, pontas=False)
    tubo([(x, 0, z) for x, z in ((-1.02, 0.22), (-0.2, 0.17), (0.6, 0.2), (1.22, 0.38))], 0.001, M.prata, pontas=False)
    cilindro(0.038, 1.9, (-0.02, 0, 1.38), M.prata)
    bola(0.055, (-0.02, 0, 2.34), M.prata)
    for (a, b, c, mat, bojo) in (((0.03, 2.22), (0.03, 0.72), (1.02, 0.72), M.branco, -0.22),
                                 ((-0.08, 2.0), (-0.08, 0.66), (-0.94, 0.66), M.prata, -0.16)):
        k, pts, faces, idx = 24, [], [], {}
        for i in range(k + 1):
            for j in range(k + 1 - i):
                u, w = i / k, j / k
                x = a[0] + (b[0] - a[0]) * u + (c[0] - a[0]) * w
                z = a[1] + (b[1] - a[1]) * u + (c[1] - a[1]) * w
                idx[i, j] = len(pts)
                pts.append((x, bojo * math.sin(PI * min(1, w * 1.6 + u * 0.15)) * (1 - u * 0.3) if w > 0 else 0, z))
        for i in range(k):
            for j in range(k - i):
                faces.append((idx[i, j], idx[i + 1, j], idx[i, j + 1]))
                if j < k - i - 1:
                    faces.append((idx[i + 1, j], idx[i + 1, j + 1], idx[i, j + 1]))
        vela = malha('vela', pts, faces, mat)
        vela.modifiers.new('esp', 'SOLIDIFY').thickness = 0.024
    tubo([(-0.02, 0, 0.68), (1.06, 0, 0.68)], 0.03, M.prata)
    perfil([(-0.02, 2.30), (-0.34, 2.20), (-0.02, 2.10)], 0.025, M.grafite, 0.008)
    for y, z, fase in ((-0.52, 0.07, 0.0), (-0.72, -0.02, 1.6)):
        tubo([(-1.25 + 2.7 * i / 24, y, z + 0.055 * math.sin(i * 0.9 + fase)) for i in range(25)], 0.036, M.prata, curvo=True)


def caca():
    for r, e, mat in ((1.08, 0.18, M.branco), (0.83, 0.22, M.grafite), (0.58, 0.26, M.branco), (0.33, 0.30, M.grafite)):
        cilindro(r, e, (0, 0, 0), mat, 'Y', 0.06)
    anel(1.08, 0.05, (0, 0, 0), M.prata, 'Y')
    bola(0.11, (0, -0.15, 0), M.prata, (1, 0.6, 1))
    ponta, cauda = Vector((0.0, -0.18, 0.0)), Vector((0.95, -1.05, 0.72))
    tubo([tuple(ponta), tuple(cauda)], 0.035, M.prata)
    eixo = (cauda - ponta).normalized()
    lado = eixo.orthogonal().normalized()
    for k in range(3):
        d = Matrix.Rotation(k * 2 * PI / 3, 3, eixo) @ lado
        base = cauda - eixo * 0.42
        pts = [base, base + eixo * 0.12 + d * 0.22, cauda + d * 0.22 + eixo * 0.06, cauda - eixo * 0.04]
        pena = malha('pena', [tuple(p) for p in pts], [(0, 1, 2, 3)], M.grafite, liso=False)
        pena.modifiers.new('esp', 'SOLIDIFY').thickness = 0.02


def poupanca():
    bola(0.76, (0, 0, 0.86), M.branco, (1.18, 0.94, 0.95))
    cilindro(0.27, 0.26, (-0.93, 0, 0.82), M.branco, 'X', 0.1)
    for y in (-0.09, 0.09):
        bola(0.045, (-1.062, y, 0.83), M.grafite, (0.4, 0.8, 1.25))
    for y in (-0.33, 0.33):
        bola(0.070, (-0.73, y, 1.15), M.grafite)
        bola(0.020, (-0.793, y * 0.98, 1.18), M.farol)
        bola(0.2, (-0.38, y * 1.3, 1.53), M.branco, (0.55, 0.85, 1.25), (math.radians(-30 if y > 0 else 30), math.radians(-12), 0))
    for x in (-0.46, 0.50):
        for y in (-0.38, 0.38):
            cilindro(0.165, 0.42, (x, y, 0.24), M.branco, 'Z', 0.07)
            cilindro(0.172, 0.10, (x, y, 0.06), M.prata, 'Z', 0.03)
    tubo([(0.86 + i * 0.012, 0.10 * math.sin(i * 0.55), 0.90 + 0.10 * math.cos(i * 0.55)) for i in range(20)], 0.032, M.branco, curvo=True)
    caixa((0.46, 0.11, 0.05), (0.04, 0, 1.573), M.grafite, 0.02)
    cilindro(0.33, 0.09, (0.04, 0, 1.98), M.prata, 'Y', 0.03)
    anel(0.26, 0.018, (0.04, -0.046, 1.98), M.branco, 'Y')
    texto('€', 0.36, M.grafite, (0.04, -0.062, 1.98))


def rc():
    cilindro(0.66, 0.14, (0, 0, 0.07), M.grafite, 'Z', 0.05)
    cilindro(0.42, 0.12, (0, 0, 0.19), M.prata, 'Z', 0.05)
    cilindro(0.075, 1.55, (0, 0, 0.98), M.prata)
    caixa((1.96, 0.11, 0.11), (0, 0, 1.70), M.prata, 0.05)
    bola(0.13, (0, 0, 1.70), M.grafite)
    bola(0.11, (0, 0, 1.92), M.branco)
    for x in (-0.92, 0.92):
        bola(0.07, (x, 0, 1.70), M.prata)
        for k in range(3):
            a = k * 2 * PI / 3 + 0.5
            tubo([(x, 0, 1.68), (x + 0.40 * math.cos(a), 0.40 * math.sin(a), 0.92)], 0.012, M.prata, pontas=False)
        torneado([(0.72, 0.06), (0.74, 0.22), (0.80, 0.36), (0.90, 0.44)], M.branco, 'Z', (x, 0, 0))
        anel(0.44, 0.024, (x, 0, 0.91), M.prata)


def empresa():
    caixa((2.20, 1.50, 0.10), (0, 0, 0.0), M.prata, 0.045)
    caixa((1.90, 1.10, 1.34), (0, 0, 0.72), M.branco, 0.07)
    caixa((2.00, 1.20, 0.34), (0, 0, 1.55), M.grafite, 0.07)
    caixa((1.30, 0.04, 0.09), (0, -0.605, 1.56), M.prata, 0.02)
    for i in range(8):
        x = -0.87 + i * 0.249
        mat = M.grafite if i % 2 else M.branco
        caixa((0.247, 0.48, 0.055), (x, -0.73, 1.20), mat, 0.02, (math.radians(26), 0, 0))
        cilindro(0.1235, 0.05, (x, -0.945, 1.095), mat, 'Y', 0.015)
    caixa((0.90, 0.05, 0.62), (-0.34, -0.555, 0.58), M.prata, 0.02)
    caixa((0.80, 0.06, 0.52), (-0.34, -0.57, 0.58), M.janela, 0.012)
    caixa((0.03, 0.07, 0.53), (-0.34, -0.58, 0.58), M.prata, 0.006)
    caixa((0.50, 0.05, 0.92), (0.52, -0.555, 0.52), M.prata, 0.02)
    caixa((0.40, 0.06, 0.84), (0.52, -0.57, 0.50), M.vidro, 0.015)
    tubo([(0.40, -0.625, 0.42), (0.40, -0.625, 0.62)], 0.018, M.prata)


def furgao(mat, giro=0.0):
    chao = 0.26
    corpo = [(-1.24, chao), (-1.28, 0.62), (-1.10, 0.76), (-0.80, 1.34), (-0.62, 1.44), (1.20, 1.44), (1.28, 1.34), (1.28, chao)]
    corpo += arco(0.76, chao, 0.33) + arco(-0.76, chao, 0.33)
    perfil(corpo, 0.98, mat, 0.11)
    perfil([(-1.00, 0.84), (-0.76, 1.28), (-0.42, 1.30), (-0.42, 0.84)], 1.01, M.vidro, 0.05)
    for y in (-0.44, 0.44):
        for x in (-0.76, 0.76):
            roda(x, 0.29, y, 0.27, giro)
    caixa((0.06, 0.20, 0.09), (-1.27, -0.30, 0.55), M.farol, 0.025)
    caixa((0.06, 0.20, 0.09), (-1.27, 0.30, 0.55), M.farol, 0.025)
    caixa((0.09, 0.90, 0.11), (-1.24, 0, 0.34), M.grafite, 0.035)
    caixa((0.05, 0.11, 0.20), (1.29, -0.36, 0.72), M.vermelho, 0.018)


def frota():
    agrupar(novos(furgao, M.grafite), (-0.55, 1.45, 0), 0.92)
    agrupar(novos(furgao, M.branco), (-0.12, -0.1, 0), 1.0)


def pessoa(x, y, k, mat):
    torneado([(0.0, 0.36 * k), (0.05 * k, 0.44 * k), (0.34 * k, 0.44 * k), (0.62 * k, 0.37 * k), (0.80 * k, 0.24 * k), (0.87 * k, 0.08 * k)],
             mat, 'Z', (x, y, 0))
    bola(0.30 * k, (x, y, 1.20 * k), mat)


def grupo():
    pessoa(-0.70, 0.30, 0.82, M.prata)
    pessoa(0.70, 0.30, 0.82, M.grafite)
    pessoa(0, -0.22, 1.05, M.branco)


def mercadorias():
    caixa((1.30, 1.08, 0.96), (-0.22, 0.05, 0.48), M.branco, 0.05)
    caixa((0.24, 1.09, 0.012), (-0.22, 0.05, 0.964), M.grafite, 0.004)
    caixa((0.24, 0.012, 0.34), (-0.22, -0.493, 0.80), M.grafite, 0.004)
    caixa((0.42, 0.012, 0.22), (-0.60, -0.493, 0.26), M.prata, 0.004)
    for k in range(5):
        caixa((0.022 + (k % 2) * 0.018, 0.012, 0.14), (-0.74 + k * 0.07, -0.502, 0.26), M.grafite, 0.002)
    caixa((0.68, 0.62, 0.56), (0.74, -0.52, 0.28), M.prata, 0.045, (0, 0, math.radians(-16)))
    caixa((0.14, 0.63, 0.012), (0.74, -0.52, 0.565), M.grafite, 0.004, (0, 0, math.radians(-16)))
    caixa((0.60, 0.55, 0.45), (-0.34, 0.05, 1.19), M.grafite, 0.04, (0, 0, math.radians(14)))
    caixa((0.13, 0.56, 0.012), (-0.34, 0.05, 1.42), M.prata, 0.004, (0, 0, math.radians(14)))


def dentes(n, r, alt):
    pts = []
    for i in range(n):
        for frac, raio in ((0.00, r - alt), (0.18, r), (0.46, r), (0.64, r - alt), (0.82, r - alt)):
            a = 2 * PI * (i + frac) / n
            pts.append((raio * math.cos(a), raio * math.sin(a)))
    return pts


def circulo(r, n=48):
    return [(r * math.cos(-2 * PI * i / n), r * math.sin(-2 * PI * i / n)) for i in range(n)]


def engrenagem():
    chato([dentes(12, 0.92, 0.2), circulo(0.30)], 0.13, 0.05, M.prata, (-0.28, 0, 0))
    anel(0.44, 0.04, (-0.28, -0.17, 0), M.branco, 'Y')
    chato([dentes(8, 0.55, 0.17), circulo(0.17)], 0.11, 0.045, M.grafite, (0.84, -0.04, 0.80), (0, math.radians(8), 0))
    chato([dentes(8, 0.42, 0.14), circulo(0.13)], 0.09, 0.035, M.branco, (0.60, -0.14, -0.72))


def portatil():
    caixa((2.00, 1.30, 0.10), (0, 0, 0.05), M.prata, 0.045)
    for i in range(12):
        for j in range(4):
            caixa((0.115, 0.105, 0.028), (-0.77 + i * 0.14, 0.40 - j * 0.14, 0.108), M.grafite, 0.012)
    caixa((0.62, 0.34, 0.012), (0, -0.39, 0.102), M.grafite, 0.004)
    t = math.radians(-14)
    cz, cy = 0.10 + 0.64 * math.cos(t), 0.62 - 0.64 * math.sin(t)
    caixa((2.00, 0.075, 1.30), (0, cy, cz), M.prata, 0.035, (t, 0, 0))
    caixa((1.86, 0.02, 1.16), (0, cy - 0.04, cz), M.ecra, 0.008, (t, 0, 0))
    esc = chato([contorno_escudo(0.30)], 0.014, 0.014, M.branco, (0, cy - 0.075, cz), (t, 0, 0))
    chato([[(-0.14, 0.02), (-0.08, 0.08), (-0.03, 0.03), (0.10, 0.16), (0.16, 0.10), (-0.03, -0.09)]], 0.008, 0.008, M.grafite, (0, cy - 0.105, cz), (t, 0, 0))
    return esc


def pasta():
    caixa((2.00, 0.62, 1.34), (0, 0, 0.68), M.grafite, 0.17)
    caixa((2.02, 0.64, 0.05), (0, 0, 0.90), M.prata, 0.012)
    tubo([(-0.42, 0, 1.33), (-0.36, 0, 1.64), (0, 0, 1.68), (0.36, 0, 1.64), (0.42, 0, 1.33)], 0.075, M.prata, curvo=True)
    for x in (-0.55, 0.55):
        caixa((0.22, 0.08, 0.27), (x, -0.31, 0.90), M.prata, 0.03)
        cilindro(0.04, 0.04, (x, -0.36, 0.86), M.grafite, 'Y', 0.01)


ESTATICOS = {
    'escudo': escudo, 'carro': carro, 'classico': classico, 'moto': moto, 'bicicleta': bicicleta, 'casa': casa,
    'condominio': condominio, 'saude': saude, 'vida': vida, 'acidentes': acidentes, 'trabalho': trabalho,
    'animais': animais, 'viagem': viagem, 'barco': barco, 'caca': caca, 'poupanca': poupanca, 'rc': rc,
    'empresa': empresa, 'frota': frota, 'grupo': grupo, 'caixa': mercadorias, 'engrenagem': engrenagem,
    'portatil': portatil, 'pasta': pasta,
}
# direção da câmara (graus): rodar à volta, subir
VISTAS = {'carro': (-38, 14), 'classico': (-32, 12), 'moto': (-14, 10), 'bicicleta': (-12, 8), 'viagem': (-10, 30),
          'barco': (-16, 10), 'frota': (-36, 14), 'portatil': (-24, 26), 'trabalho': (-30, 16), 'caca': (-22, 14),
          'engrenagem': (-24, 14), 'escudo': (-22, 10), 'saude': (-24, 14), 'animais': (-22, 12), 'vida': (-20, 10),
          'poupanca': (-42, 14), 'caixa': (-28, 24), 'grupo': (-18, 14), 'rc': (-18, 14)}


# ---------------------------------------------------------------- os três botões (animados)
def botao_impressora(n):
    caixa((2.15, 1.70, 0.28), (0, 0, 0.14), M.grafite, 0.09)
    caixa((0.46, 0.03, 0.12), (-0.62, -0.855, 0.14), M.ecra, 0.012)
    cilindro(0.07, 0.07, (0.68, -0.87, 0.14), M.prata, 'Y', 0.02)
    for x in (-0.95, 0.95):
        caixa((0.12, 0.14, 1.95), (x, 0.40, 1.24), M.prata, 0.03)
    caixa((2.02, 0.14, 0.12), (0, 0.40, 2.26), M.prata, 0.03)
    caixa((1.34, 1.18, 0.06), (0, -0.04, 0.32), M.prata, 0.02)
    caixa((1.24, 1.08, 0.02), (0, -0.04, 0.356), M.grafite, 0.006)
    base, alto = 0.36, 1.12

    def raio(u):
        return 0.27 + 0.17 * math.sin(u * 4.3 + 0.55) - 0.05 * u

    carro_x = caixa((2.0, 0.09, 0.09), (0, 0.33, 1.0), M.prata, 0.03)
    braco = caixa((0.09, 0.34, 0.07), (0, 0.16, 1.0), M.grafite, 0.02)
    cabeca = caixa((0.30, 0.24, 0.28), (0, -0.04, 1.0), M.grafite, 0.05)
    tampa = caixa((0.20, 0.03, 0.07), (0, -0.17, 1.04), M.azul, 0.012)
    bico = cilindro(0.015, 0.10, (0, -0.04, 0.82), M.prata, 'Z', 0.0, 0.075)
    ponta = bola(0.024, (0, -0.04, 0.77), M.farol)
    pecas = []

    def quadro(i):
        for o in pecas:
            bpy.data.objects.remove(o, do_unlink=True)
        pecas.clear()
        p = min(1.0, 0.12 + 0.88 * i / (n * 0.82))
        camadas = max(2, int(p * 36))
        perfil_vaso = []
        for c in range(camadas + 1):
            u = c / 36
            r = raio(u)
            perfil_vaso += [(base + u * alto, r), (base + u * alto + 0.022, r + 0.009)]
        pecas.append(torneado(perfil_vaso, M.azul, 'Z', (0, -0.04, 0)))
        topo = base + camadas / 36 * alto
        a = 2 * PI * i * 3 / n
        r = raio(camadas / 36)
        x, y = math.cos(a) * r * 0.9, -0.04 + math.sin(a) * r * 0.6
        if i > n * 0.82:
            x, y, topo = 0.55, -0.04, topo + 0.18
        z = topo + 0.11
        cabeca.location = (x, y, z + 0.19)
        tampa.location = (x, y - 0.13, z + 0.23)
        bico.location = (x, y, z + 0.01)
        ponta.location = (x, y, z - 0.045)
        braco.location = (x, (y + 0.33) / 2, z + 0.22)
        braco.scale = (1, max(0.2, (0.33 - y) / 0.34), 1)
        carro_x.location = (0, 0.33, z + 0.22)

    return quadro, (-26, 16), 7


def botao_transfer(n):
    pecas = novos(carro, 0.0)
    corpo = agrupar(pecas, (0, 0, 0.06))
    caixa((3.7, 1.95, 0.10), (0, 0, -0.01), M.grafite, 0.05)
    riscos = [caixa((0.34, 0.07, 0.015), (0, -0.80, 0.045), M.branco, 0.006) for _ in range(4)]
    rodas = [o for o in pecas if o.name.startswith('caixa') and o.dimensions.z < 0.13 and abs(o.location.z - 0.28) < 0.11 and abs(abs(o.location.x) - 0.86 * L) < 0.11]
    origem = [(o, o.location.copy()) for o in rodas]

    def quadro(i):
        f = i / n
        for k, r in enumerate(riscos):
            r.location.x = ((k + f) % 4) * 0.9 - 1.6
        corpo.location.z = 0.06 + 0.012 * math.sin(2 * PI * f * 2)
        giro = f * 2 * PI / 5 * 2
        for o, p in origem:
            cx = 0.86 * L if p.x > 0 else -0.86 * L
            rel = Vector((p.x - cx, 0, p.z - 0.28))
            novo = Matrix.Rotation(giro, 3, 'Y') @ rel
            o.location = (cx + novo.x, p.y, 0.28 + novo.z)
            o.rotation_euler.y = math.atan2(novo.x, novo.z)

    return quadro, (-36, 16), 9


def botao_seguros(n):
    pecas = novos(escudo)
    centro = agrupar(pecas)
    orbita = bpy.data.objects.new('orbita', None)
    bpy.context.collection.objects.link(orbita)
    orbita.rotation_euler = (math.radians(14), math.radians(-12), 0)
    aro = anel(1.62, 0.018, (0, 0, -0.1), M.prata)
    aro.parent = orbita
    a = agrupar(novos(coracao, 0.3, 0.42, M.branco, (0, 0, 0)))
    b = agrupar(novos(chato, [cruz(0.27)], 0.04, 0.035, M.prata))
    c = agrupar(novos(bola, 0.1, (0, 0, 0), M.branco))
    for o in (a, b, c):
        o.parent = orbita

    def quadro(i):
        f = i / n
        for k, o in enumerate((a, b, c)):
            ang = 2 * PI * (f + k) / 3
            o.location = (1.62 * math.cos(ang), 1.62 * math.sin(ang), -0.1)
        centro.rotation_euler.z = math.radians(20) * math.sin(2 * PI * f)

    return quadro, (-12, 12), 0


ANIMADOS = {'impressora': botao_impressora, 'carro': botao_transfer, 'escudo': botao_seguros}


# ---------------------------------------------------------------- estúdio
def estudio(larg, alt, amostras):
    cena = bpy.context.scene
    cena.render.engine = 'CYCLES'
    cena.cycles.samples = amostras
    cena.cycles.use_adaptive_sampling = True
    cena.cycles.use_denoising = True
    cena.cycles.denoiser = 'OPENIMAGEDENOISE'
    cena.render.film_transparent = True
    cena.render.use_persistent_data = True
    cena.render.resolution_x, cena.render.resolution_y = larg, alt
    cena.render.image_settings.file_format = 'PNG'
    cena.render.image_settings.color_mode = 'RGBA'
    cena.view_settings.view_transform = 'Standard'

    mundo = bpy.data.worlds.new('mundo')
    cena.world = mundo
    mundo.use_nodes = True
    nt = mundo.node_tree
    nt.nodes.clear()
    coord, sep = nt.nodes.new('ShaderNodeTexCoord'), nt.nodes.new('ShaderNodeSeparateXYZ')
    mapa, rampa = nt.nodes.new('ShaderNodeMapRange'), nt.nodes.new('ShaderNodeValToRGB')
    fundo, saida = nt.nodes.new('ShaderNodeBackground'), nt.nodes.new('ShaderNodeOutputWorld')
    nt.links.new(coord.outputs['Generated'], sep.inputs[0])
    nt.links.new(sep.outputs['Z'], mapa.inputs['Value'])
    mapa.inputs['From Min'].default_value, mapa.inputs['From Max'].default_value = -1, 1
    nt.links.new(mapa.outputs['Result'], rampa.inputs['Fac'])
    pontos = rampa.color_ramp.elements
    pontos[0].position, pontos[0].color = 0.0, (0.03, 0.03, 0.035, 1)
    pontos[1].position, pontos[1].color = 1.0, (0.75, 0.76, 0.8, 1)
    for pos, v in ((0.44, 0.07), (0.52, 0.42), (0.66, 0.16)):
        e = pontos.new(pos)
        e.color = (v, v, v * 1.04, 1)
    nt.links.new(rampa.outputs['Color'], fundo.inputs['Color'])
    nt.links.new(fundo.outputs['Background'], saida.inputs['Surface'])

    for pos, forca, tam in (((-3.6, -3.4, 4.6), 250, 2.4), ((4.8, -2.6, 1.2), 90, 3.0), ((2.2, 3.4, 3.2), 320, 1.6), ((-0.8, -6.0, 0.9), 110, 3.0)):
        luz = bpy.data.lights.new('luz', 'AREA')
        luz.energy, luz.size = forca, tam
        o = bpy.data.objects.new('luz', luz)
        bpy.context.collection.objects.link(o)
        o.location = pos
        o.rotation_euler = Vector(pos).to_track_quat('Z', 'Y').to_euler()


def vertices():
    deps = bpy.context.evaluated_depsgraph_get()
    saida = []
    for o in bpy.context.scene.objects:
        if o.type in {'MESH', 'CURVE', 'FONT'}:
            ev = o.evaluated_get(deps)
            me = ev.to_mesh()
            if me:
                saida += [ev.matrix_world @ v.co for v in me.vertices]
            ev.to_mesh_clear()
    return saida


def caixa_da_forma(imagens):
    caixas = [im.split()[3].point(lambda a: 255 if a > 40 else 0).getbbox() for im in imagens]
    return (min(c[0] for c in caixas), min(c[1] for c in caixas), max(c[2] for c in caixas), max(c[3] for c in caixas))


def assentar(im, moldura, forca=165):
    """Sombra macia debaixo da peça, como se estivesse pousada."""
    x0, _, x1, y1 = moldura
    w = x1 - x0
    h = max(8, w * 0.13)
    cx, cy = (x0 + x1) / 2, y1 - h * 0.42
    camada = Image.new('L', im.size, 0)
    ImageDraw.Draw(camada).ellipse((cx - w * 0.43, cy - h / 2, cx + w * 0.43, cy + h / 2), fill=forca)
    sombra = Image.new('RGBA', im.size, (0, 0, 0, 0))
    sombra.putalpha(camada.filter(ImageFilter.GaussianBlur(h * 0.30)))
    return Image.alpha_composite(sombra, im)


def enquadrar(pts, vista, larg, alt, margem):
    """Põe a câmara a ver todos os pontos."""
    az, el = (math.radians(a) for a in vista)
    d = Vector((math.sin(az) * math.cos(el), -math.cos(az) * math.cos(el), math.sin(el)))
    direita = (-d).cross(Vector((0, 0, 1))).normalized()
    cima = direita.cross(-d).normalized()
    centro = (Vector(map(min, zip(*pts))) + Vector(map(max, zip(*pts)))) / 2
    for eixo in (direita, cima):
        proj = [(p - centro).dot(eixo) for p in pts]
        centro += eixo * (max(proj) + min(proj)) / 2
    fov = math.radians(24)
    maior = max(larg, alt)
    tx, ty = math.tan(fov / 2) * larg / maior, math.tan(fov / 2) * alt / maior
    dist = max((p - centro).dot(d) + max(abs((p - centro).dot(direita)) / tx, abs((p - centro).dot(cima)) / ty) for p in pts) * margem
    cam = bpy.data.cameras.new('camara')
    cam.angle = fov
    o = bpy.data.objects.new('camara', cam)
    bpy.context.collection.objects.link(o)
    o.location = centro + d * dist
    o.rotation_euler = (-d).to_track_quat('-Z', 'Y').to_euler()
    bpy.context.scene.camera = o


def render(caminho):
    bpy.context.scene.render.filepath = caminho
    bpy.ops.render.render(write_still=True)


def preparar():
    bpy.ops.wm.read_factory_settings(use_empty=True)
    materiais()


def estatico(nome, saida, rapido):
    preparar()
    lado = 720 if nome == 'escudo' else 400
    if rapido:
        lado = 300
    estudio(lado, lado, 16 if rapido else 96)
    ESTATICOS[nome]()
    bpy.context.view_layer.update()
    enquadrar(vertices(), VISTAS.get(nome, (-28, 16)), lado, lado, 1.14)
    with tempfile.TemporaryDirectory() as tmp:
        png = os.path.join(tmp, 'q.png')
        render(png)
        im = Image.open(png).convert('RGBA')
    # os que não assentam no chão (avião, coração…) ficam sem sombra
    if nome not in {'viagem', 'vida', 'saude', 'engrenagem', 'escudo', 'caca', 'animais'}:
        im = assentar(im, caixa_da_forma([im]))
    im.save(os.path.join(saida, nome + '.webp'), quality=88, alpha_quality=92, method=6)


def animado(nome, saida, rapido):
    preparar()
    larg, alt = (390, 270) if rapido else (520, 360)
    n = 6 if rapido else 30
    estudio(larg, alt, 12 if rapido else 48)
    quadro, vista, balanco = ANIMADOS[nome](n)
    raiz = None
    if balanco:
        raiz = bpy.data.objects.new('raiz', None)
        bpy.context.collection.objects.link(raiz)
        for o in list(bpy.context.scene.objects):
            if o.parent is None and o.type != 'LIGHT' and o is not raiz:
                o.parent = raiz
    pts = []
    for i in range(0, n, max(1, n // 6)):
        quadro(i)
        if raiz:
            raiz.rotation_euler.z = math.radians(balanco) * math.sin(2 * PI * i / n)
            for o in bpy.context.scene.objects:
                if o.parent is None and o.type != 'LIGHT' and o is not raiz:
                    o.parent = raiz
        bpy.context.view_layer.update()
        pts += vertices()
    enquadrar(pts, vista, larg, alt, 1.1)
    with tempfile.TemporaryDirectory() as tmp:
        imagens = []
        for i in range(n):
            quadro(i)
            if raiz:
                raiz.rotation_euler.z = math.radians(balanco) * math.sin(2 * PI * i / n)
                for o in bpy.context.scene.objects:
                    if o.parent is None and o.type not in {'LIGHT', 'CAMERA'} and o is not raiz:
                        o.parent = raiz
            png = os.path.join(tmp, '%02d.png' % i)
            render(png)
            imagens.append(Image.open(png).convert('RGBA'))
        if nome != 'escudo':
            moldura = caixa_da_forma(imagens)
            imagens = [assentar(im, moldura) for im in imagens]
        imagens[0].save(os.path.join(saida, nome + '-anim.webp'), save_all=True, append_images=imagens[1:],
                        duration=90, loop=0, quality=80, alpha_quality=85, method=4)
        # imagem parada, para quem pede menos movimento
        imagens[int(n * 0.75) if nome == 'impressora' else 0].save(os.path.join(saida, nome + '-botao.webp'), quality=88, alpha_quality=92, method=6)


if __name__ == '__main__':
    args = [a for a in sys.argv[1:] if not a.startswith('--')]
    if not args:
        sys.exit(__doc__)
    saida, nomes = args[0], args[1:]
    os.makedirs(saida, exist_ok=True)
    rapido = '--rapido' in sys.argv
    for nome in nomes or [*ESTATICOS, *('botao-' + k for k in ANIMADOS)]:
        if nome.startswith('botao-'):
            animado(nome[6:], saida, rapido)
        else:
            estatico(nome, saida, rapido)
        print('pronto', nome, flush=True)
