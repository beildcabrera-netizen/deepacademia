<?php

namespace App\Services\Core;

use App\Models\Core\ReminderMessage;
use App\Models\Core\Setting;
use Illuminate\Support\Str;

class ReminderService
{
    /**
     * Reemplaza placeholders en el mensaje con datos del alumno.
     * Placeholders disponibles:
     * {name}, {group}, {days_remaining}, {amount}, {age}, {tutor_name}, {business_name}
     */
    public static function renderMessage(ReminderMessage $plantilla, array $context = []): string
    {
        $mensaje = $plantilla->message_template;

        $reemplazos = [
            '{business_name}' => Setting::obtener('nombre_negocio', 'Academia de Natación'),
            '{name}' => $context['name'] ?? 'Cliente',
            '{group}' => $context['group'] ?? 'N/A',
            '{days_remaining}' => $context['days_remaining'] ?? '',
            '{amount}' => isset($context['amount']) ? '$' . number_format($context['amount'], 2) : '',
            '{age}' => $context['age'] ?? '',
            '{tutor_name}' => $context['tutor_name'] ?? '',
        ];

        foreach ($reemplazos as $key => $value) {
            $mensaje = Str::replace($key, $value, $mensaje);
        }

        return $mensaje;
    }

    /**
     * Genera el enlace de WhatsApp con mensaje predefinido.
     */
    public static function generarWhatsAppLink(string $telefono, string $mensaje): string
    {
        $telefono = preg_replace('/[^0-9]/', '', $telefono);

        return 'https://wa.me/' . $telefono . '?text=' . urlencode($mensaje);
    }

    /**
     * Obtiene la plantilla activa para un tipo específico.
     */
    public static function getPlantillaActiva(string $tipo): ?ReminderMessage
    {
        return ReminderMessage::where('type', $tipo)
            ->where('is_active', true)
            ->first();
    }
}
