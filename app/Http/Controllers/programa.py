import matplotlib

def rgb_to_hsv(r, g, b):
    # Convertir los valores de RGB a valores en el rango 0-1
    r, g, b = r / 255.0, g / 255.0, b / 255.0

    # Encontrar el valor máximo y mínimo de los tres valores
    max_value = max(r, g, b)
    min_value = min(r, g, b)

    # Calcular el valor de H
    if max_value == min_value:
        hue = 0
    elif max_value == r:
        hue = ((g - b) / (max_value - min_value)) % 6
    elif max_value == g:
        hue = ((b - r) / (max_value - min_value)) + 2
    elif max_value == b:
        hue = ((r - g) / (max_value - min_value)) + 4

    hue *= 60

    # Calcular el valor de S
    if max_value == 0:
        saturation = 0
    else:
        saturation = (max_value - min_value) / max_value

    # Calcular el valor de V
    value = max_value

    # Devolver los valores de H, S y V en el rango 0-255
    return hue / 2, saturation * 255, value * 255


# Ejemplo de uso
r, g, b = 251, 220, 165
h, s, v = rgb_to_hsv(r, g, b)
print('RGB: ({}, {}, {}) -> HSV: ({}, {}, {})'.format(r, g, b, h, s, v))
