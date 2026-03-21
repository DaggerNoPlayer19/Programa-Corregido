import numpy as np
import matplotlib.pyplot as plt
from matplotlib.widgets import Slider

#Funciones del fractal 
def koch_segment(p1, p2, level):
    """Devuelve los puntos entre p1 y p2 en el nivel dado"""
    if level == 0:
        return [p1, p2]
    p1, p2 = np.array(p1), np.array(p2)
    v = p2 - p1
    a = p1 + v / 3
    b = p1 + v * 2 / 3
    angle = np.arctan2(v[1], v[0]) - np.pi / 3
    length = np.linalg.norm(v) / 3
    c = a + length * np.array([np.cos(angle), np.sin(angle)])

    # Construcción recursiva
    segs = []
    segs += koch_segment(p1, a, level - 1)[:-1]
    segs += koch_segment(a, c, level - 1)[:-1]
    segs += koch_segment(c, b, level - 1)[:-1]
    segs += koch_segment(b, p2, level - 1)
    return segs

def koch_snowflake(level):
    """Devuelve los puntos del copo de nieve completo"""
    t = 1.0
    p1 = np.array([0.0, 0.0])
    p2 = np.array([t, 0.0])
    p3 = np.array([0.5, np.sqrt(3)/2 * t])
    seg1 = koch_segment(p1, p2, level)[:-1]
    seg2 = koch_segment(p2, p3, level)[:-1]
    seg3 = koch_segment(p3, p1, level)[:-1]
    pts = np.vstack([seg1, seg2, seg3, [seg1[0]]])
    return pts

# Gráfica interactiva 
fig, ax = plt.subplots(figsize=(6,6))
plt.subplots_adjust(bottom=0.25)
ax.set_aspect('equal')
ax.set_xlim(-0.2, 1.2)
ax.set_ylim(-0.1, 1.0)
ax.set_title("Copo de Nieve de Koch")

# Dibujo inicial
pts = koch_snowflake(0)
(line,) = ax.plot(pts[:,0], pts[:,1], color='blue')

# cambiar el nivel de recursión
axcolor = 'lightgoldenrodyellow'
ax_slider = plt.axes([0.25, 0.1, 0.5, 0.03], facecolor=axcolor)
slider = Slider(ax_slider, 'Nivel', 0, 5, valinit=0, valstep=1)

def update(val):
    level = int(slider.val)
    pts = koch_snowflake(level)
    line.set_data(pts[:,0], pts[:,1])
    fig.canvas.draw_idle()

slider.on_changed(update)

plt.show()
