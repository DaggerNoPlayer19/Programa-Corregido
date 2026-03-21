import numpy as np
import matplotlib.pyplot as plt
from matplotlib.widgets import Slider
from math import comb
from scipy.interpolate import BSpline
# Figura inicial (triángulo)
original_points = np.array([
    [0, 0, 1],
    [1, 0, 1],
    [0.5, 1, 1],
    [0, 0, 1]
])
# Función para aplicar transformaciones
def transform_points(points, matrix):
    return np.dot(points, matrix.T)
# Curva Bézier (Bernstein)
def bezier_curve(control_points, num_points=100):
    n = len(control_points) - 1
    t = np.linspace(0, 1, num_points)
    curve = np.zeros((num_points, 2))
    for i in range(n + 1):
        binomial = comb(n, i)
        curve += binomial * ((1 - t) ** (n - i))[:, None] * (t ** i)[:, None] * control_points[i]
    return curve
# Curva B-spline
def bspline_curve(control_points, num_points=100):
    k = 3  # grado
    n = len(control_points)
    t = np.linspace(0, 1, num_points)
    knots = np.concatenate(([0] * k, np.linspace(0, 1, n - k + 1), [1] * k))
    bspline = BSpline(knots, control_points, k)
    return bspline(t)
# Puntos de control para curvas
control_points_bezier = np.array([[0, 0], [1, 2], [3, 3], [4, 0]])  # Bézier cúbica
control_points_bspline = np.array([[0, 0], [1, 2], [3, 3], [4, 0], [5, 2]])  # B-spline
# Configuración de la figura
fig, ax = plt.subplots(1, 2, figsize=(12, 6))
plt.subplots_adjust(left=0.25, bottom=0.45)
# Subplot 1: Transformaciones
ax[0].set_title("Transformaciones 2D")
l1, = ax[0].plot(original_points[:, 0], original_points[:, 1], 'bo-', label='Original')
l2, = ax[0].plot([], [], 'ro-', label='Transformada')
ax[0].axis('equal')
ax[0].grid(True)
ax[0].legend()
# Subplot 2: Curvas
ax[1].set_title("Curvas Bézier y B-spline")
bezier = bezier_curve(control_points_bezier)
bspline = bspline_curve(control_points_bspline)
curve_bezier, = ax[1].plot(bezier[:, 0], bezier[:, 1], 'r-', label='Bézier')
curve_bspline, = ax[1].plot(bspline[:, 0], bspline[:, 1], 'g-', label='B-spline')
ax[1].plot(control_points_bezier[:, 0], control_points_bezier[:, 1], 'bo--', label='Control Bézier')
ax[1].plot(control_points_bspline[:, 0], control_points_bspline[:, 1], 'mo--', label='Control B-spline')
ax[1].grid(True)
ax[1].legend()
# Sliders para transformaciones
axcolor = 'lightgoldenrodyellow'
slider_axes = [
    plt.axes([0.25, 0.35, 0.65, 0.03], facecolor=axcolor),
    plt.axes([0.25, 0.30, 0.65, 0.03], facecolor=axcolor),
    plt.axes([0.25, 0.25, 0.65, 0.03], facecolor=axcolor),
    plt.axes([0.25, 0.20, 0.65, 0.03], facecolor=axcolor),
    plt.axes([0.25, 0.15, 0.65, 0.03], facecolor=axcolor),
    plt.axes([0.25, 0.10, 0.65, 0.03], facecolor=axcolor),
    plt.axes([0.25, 0.05, 0.65, 0.03], facecolor=axcolor)
]
s_tx = Slider(slider_axes[0], 'Traslación X', -5.0, 5.0, valinit=0)
s_ty = Slider(slider_axes[1], 'Traslación Y', -5.0, 5.0, valinit=0)
s_sx = Slider(slider_axes[2], 'Escalamiento X', 0.1, 3.0, valinit=1)
s_sy = Slider(slider_axes[3], 'Escalamiento Y', 0.1, 3.0, valinit=1)
s_angle = Slider(slider_axes[4], 'Ángulo (°)', -180, 180, valinit=0)
s_shx = Slider(slider_axes[5], 'Sesgado X', -2.0, 2.0, valinit=0)
s_shy = Slider(slider_axes[6], 'Sesgado Y', -2.0, 2.0, valinit=0)
# Función para actualizar transformaciones
def update(val):
    tx = s_tx.val
    ty = s_ty.val
    sx = s_sx.val
    sy = s_sy.val
    angle = np.radians(s_angle.val)
    shx = s_shx.val
    shy = s_shy.val
    # Matrices
    T = np.array([[1, 0, tx], [0, 1, ty], [0, 0, 1]])
    S = np.array([[sx, 0, 0], [0, sy, 0], [0, 0, 1]])
    R = np.array([[np.cos(angle), -np.sin(angle), 0],
                  [np.sin(angle), np.cos(angle), 0],
                  [0, 0, 1]])
    SH = np.array([[1, shx, 0], [shy, 1, 0], [0, 0, 1]])
    M = T @ S @ R @ SH
    transformed = transform_points(original_points, M)
    l2.set_xdata(transformed[:, 0])
    l2.set_ydata(transformed[:, 1])
    fig.canvas.draw_idle()
# Conectar sliders
for slider in [s_tx, s_ty, s_sx, s_sy, s_angle, s_shx, s_shy]:
    slider.on_changed(update)

update(None)
plt.show()
