
import numpy as np
import matplotlib.pyplot as plt
from matplotlib.widgets import Slider
from mpl_toolkits.mplot3d.art3d import Poly3DCollection

# ----------------- Matrices 3D (4x4) -----------------
def mat4_translate(tx, ty, tz):
    M = np.eye(4)
    M[:3, 3] = [tx, ty, tz]
    return M

def mat4_scale(sx, sy, sz):
    return np.diag([sx, sy, sz, 1.0])

def mat4_rotate_x(deg):
    r = np.deg2rad(deg)
    c, s = np.cos(r), np.sin(r)
    M = np.eye(4)
    M[1, 1], M[1, 2] = c, -s
    M[2, 1], M[2, 2] = s, c
    return M

def mat4_rotate_y(deg):
    r = np.deg2rad(deg)
    c, s = np.cos(r), np.sin(r)
    M = np.eye(4)
    M[0, 0], M[0, 2] = c, s
    M[2, 0], M[2, 2] = -s, c
    return M

def mat4_rotate_z(deg):
    r = np.deg2rad(deg)
    c, s = np.cos(r), np.sin(r)
    M = np.eye(4)
    M[0, 0], M[0, 1] = c, -s
    M[1, 0], M[1, 1] = s, c
    return M

def mat4_shear(shxy=0, shxz=0, shyx=0, shyz=0, shzx=0, shzy=0):
    M = np.eye(4)
    M[0, 1], M[0, 2] = shxy, shxz
    M[1, 0], M[1, 2] = shyx, shyz
    M[2, 0], M[2, 1] = shzx, shzy
    return M

def apply_transform_3d(M, verts):
    """Aplica matriz 4x4 a vértices Nx3"""
    V = np.hstack([verts, np.ones((verts.shape[0], 1))])
    R = (M @ V.T).T
    return R[:, :3]

# ----------------- Geometría del cubo -----------------
cube_verts = np.array([
    [-0.5, -0.5, -0.5],
    [ 0.5, -0.5, -0.5],
    [ 0.5,  0.5, -0.5],
    [-0.5,  0.5, -0.5],
    [-0.5, -0.5,  0.5],
    [ 0.5, -0.5,  0.5],
    [ 0.5,  0.5,  0.5],
    [-0.5,  0.5,  0.5]
])

cube_faces = [
    [0, 1, 2, 3],  # base inferior
    [4, 5, 6, 7],  # base superior
    [0, 1, 5, 4],  # cara frontal
    [2, 3, 7, 6],  # cara trasera
    [1, 2, 6, 5],  # lado derecho
    [0, 3, 7, 4]   # lado izquierdo
]

# ----------------- Gráfica -----------------
fig = plt.figure(figsize=(8, 7))
ax = fig.add_subplot(111, projection='3d')
plt.subplots_adjust(left=0.25, bottom=0.3)

def draw_cube(M):
    ax.cla()
    ax.set_title("Cubo 3D con Transformaciones")
    ax.set_xlim(-2, 2)
    ax.set_ylim(-2, 2)
    ax.set_zlim(-2, 2)
    ax.set_box_aspect([1, 1, 1])
    ax.grid(True)

    transformed = apply_transform_3d(M, cube_verts)
    faces = [[transformed[i] for i in f] for f in cube_faces]
    poly3d = Poly3DCollection(faces, alpha=0.6, facecolor='orange', edgecolor='k')
    ax.add_collection3d(poly3d)

# ----------------- Sliders -----------------
axcolor = 'lightgoldenrodyellow'
ax_tx = plt.axes([0.25, 0.22, 0.65, 0.03], facecolor=axcolor)
ax_ty = plt.axes([0.25, 0.18, 0.65, 0.03], facecolor=axcolor)
ax_tz = plt.axes([0.25, 0.14, 0.65, 0.03], facecolor=axcolor)
ax_rx = plt.axes([0.25, 0.10, 0.65, 0.03], facecolor=axcolor)
ax_ry = plt.axes([0.25, 0.06, 0.65, 0.03], facecolor=axcolor)
ax_rz = plt.axes([0.25, 0.02, 0.65, 0.03], facecolor=axcolor)

s_tx = Slider(ax_tx, 'Trasl X', -1.5, 1.5, valinit=0)
s_ty = Slider(ax_ty, 'Trasl Y', -1.5, 1.5, valinit=0)
s_tz = Slider(ax_tz, 'Trasl Z', -1.5, 1.5, valinit=0)
s_rx = Slider(ax_rx, 'Rot X', -180, 180, valinit=0)
s_ry = Slider(ax_ry, 'Rot Y', -180, 180, valinit=0)
s_rz = Slider(ax_rz, 'Rot Z', -180, 180, valinit=0)

def update(val):
    # Crear matriz total
    T = mat4_translate(s_tx.val, s_ty.val, s_tz.val)
    Rx = mat4_rotate_x(s_rx.val)
    Ry = mat4_rotate_y(s_ry.val)
    Rz = mat4_rotate_z(s_rz.val)
    S = mat4_scale(1.0, 1.0, 1.0)  # puedes agregar sliders si quieres escalar
    Sh = mat4_shear(0.2, 0, 0, 0, 0, 0)  # sesgado fijo de ejemplo

    M = T @ Rz @ Ry @ Rx @ Sh @ S  # orden: escala → shear → rot → trasl
    draw_cube(M)
    fig.canvas.draw_idle()

# Conectar sliders
for s in (s_tx, s_ty, s_tz, s_rx, s_ry, s_rz):
    s.on_changed(update)

# Mostrar
update(None)
plt.show()