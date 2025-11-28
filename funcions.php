<?php

/**
 * Genera un nombre único para un archivo manteniendo su extensión.
 */
function generarNombreUnico($extension)
{
    return uniqid('img_', true) . '.' . strtolower($extension);
}

/**
 * Valida si un archivo subido es realmente una imagen permitida.
 */
function validarImagen($tmp_name)
{
    $info = @getimagesize($tmp_name);

    if (!$info) {
        return false;
    }

    $tipos_permitidos = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF];

    return in_array($info[2], $tipos_permitidos);
}

/**
 * Redimensiona una imagen al máximo permitido manteniendo proporción.
 */
function redimensionarImagen($ruta, $max_ancho = 800, $max_alto = 600)
{
    if (!file_exists($ruta)) {
        return false;
    }

    $info = getimagesize($ruta);
    if (!$info) {
        return false;
    }

    list($ancho_orig, $alto_orig, $tipo) = $info;

    // Si ya está dentro de los límites → no necesitamos modificarla
    if ($ancho_orig <= $max_ancho && $alto_orig <= $max_alto) {
        return true;
    }

    // Calcular proporción
    if ($ancho_orig > $alto_orig) {
        $ancho_nuevo = $max_ancho;
        $alto_nuevo = intval($alto_orig * ($max_ancho / $ancho_orig));
    } else {
        $alto_nuevo = $max_alto;
        $ancho_nuevo = intval($ancho_orig * ($max_alto / $alto_orig));
    }

    // Crear el recurso de imagen original
    switch ($tipo) {
        case IMAGETYPE_JPEG:
            $img = imagecreatefromjpeg($ruta);
            break;
        case IMAGETYPE_PNG:
            $img = imagecreatefrompng($ruta);
            break;
        case IMAGETYPE_GIF:
            $img = imagecreatefromgif($ruta);
            break;
        default:
            return false;
    }

    // Crear nueva imagen redimensionada
    $nueva = imagecreatetruecolor($ancho_nuevo, $alto_nuevo);

    // Preservar transparencia para PNG y GIF
    if ($tipo == IMAGETYPE_PNG || $tipo == IMAGETYPE_GIF) {
        imagealphablending($nueva, false);
        imagesavealpha($nueva, true);
        $trans = imagecolorallocatealpha($nueva, 255, 255, 255, 127);
        imagefilledrectangle($nueva, 0, 0, $ancho_nuevo, $alto_nuevo, $trans);
    }

    // Redimensionar
    imagecopyresampled(
        $nueva, $img,
        0, 0, 0, 0,
        $ancho_nuevo, $alto_nuevo,
        $ancho_orig, $alto_orig
    );

    // Guardar según tipo
    switch ($tipo) {
        case IMAGETYPE_JPEG:
            imagejpeg($nueva, $ruta, 85);
            break;
        case IMAGETYPE_PNG:
            imagepng($nueva, $ruta);
            break;
        case IMAGETYPE_GIF:
            imagegif($nueva, $ruta);
            break;
    }

    // Ya NO usamos imagedestroy → PHP gestiona la memoria solo
    return true;
}

/**
 * Procesa una imagen subida:
 * - valida que sea imagen
 * - genera nombre único
 * - mueve archivo
 * - redimensiona
 */
function procesarImagenSubida($campo, $directorio, $max_ancho = 800, $max_alto = 600)
{
    if (!isset($_FILES[$campo]) || $_FILES[$campo]['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $tmp = $_FILES[$campo]['tmp_name'];

    if (!validarImagen($tmp)) {
        return false;
    }

    // Obtener extensión real
    $info = getimagesize($tmp);
    $ext = image_type_to_extension($info[2], false);

    $nombre = generarNombreUnico($ext);
    $ruta_final = rtrim($directorio, '/') . '/' . $nombre;

    if (!move_uploaded_file($tmp, $ruta_final)) {
        return false;
    }

    // Redimensionar si es necesario
    redimensionarImagen($ruta_final, $max_ancho, $max_alto);

    return $nombre;
}

?>
