<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Core\ReminderMessage;
use App\Services\Core\ReminderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReminderMessageController extends Controller
{
    public function index()
    {
        $plantillas = ReminderMessage::orderBy('type')->orderBy('created_at', 'desc')->paginate(20);

        return view('core.reminders.index', compact('plantillas'));
    }

    public function create()
    {
        return view('core.reminders.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:birthday,expiration,promotion,custom',
            'subject' => 'required|string|max:255',
            'message_template' => 'required|string|max:2000',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        ReminderMessage::create([
            'type' => $request->type,
            'subject' => $request->subject,
            'message_template' => $request->message_template,
            'is_active' => $request->has('is_active'),
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('reminders.index')
            ->with('exito', 'Plantilla creada correctamente.');
    }

    public function edit(ReminderMessage $reminder)
    {
        return view('core.reminders.edit', compact('reminder'));
    }

    public function update(Request $request, ReminderMessage $reminder)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:birthday,expiration,promotion,custom',
            'subject' => 'required|string|max:255',
            'message_template' => 'required|string|max:2000',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $reminder->update([
            'type' => $request->type,
            'subject' => $request->subject,
            'message_template' => $request->message_template,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('reminders.index')
            ->with('exito', 'Plantilla actualizada.');
    }

    public function destroy(ReminderMessage $reminder)
    {
        $reminder->delete();

        return redirect()->route('reminders.index')
            ->with('exito', 'Plantilla eliminada.');
    }

    /**
     * Vista previa en tiempo real del mensaje (AJAX).
     */
    public function preview(Request $request)
    {
        $template = $request->input('template');
        $contexto = $request->input('context', []);

        $defaultContext = [
            'name' => 'María López',
            'group' => 'Intermedio',
            'days_remaining' => '5',
            'amount' => 150.00,
            'age' => '8',
            'tutor_name' => 'Carlos López',
        ];
        $contexto = array_merge($defaultContext, $contexto);

        $plantilla = new ReminderMessage(['message_template' => $template]);
        $mensajeRenderizado = ReminderService::renderMessage($plantilla, $contexto);

        return response()->json(['preview' => $mensajeRenderizado]);
    }

    /**
     * Envía una prueba de WhatsApp (abre el enlace en una nueva ventana).
     */
    public function test(Request $request, ReminderMessage $reminder)
    {
        $telefonoPrueba = $request->input('telefono', '59170000000');
        $contexto = [
            'name' => 'Juan Pérez (Prueba)',
            'group' => 'Principiantes',
            'days_remaining' => '3',
            'amount' => 120.00,
            'age' => '10',
            'tutor_name' => 'Ana Pérez',
        ];

        $mensaje = ReminderService::renderMessage($reminder, $contexto);
        $link = ReminderService::generarWhatsAppLink($telefonoPrueba, $mensaje);

        return redirect()->away($link);
    }
}
