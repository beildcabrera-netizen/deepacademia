<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Sistema Unificado - Academia + Tienda')</title>
    @vite(['resources/css/app.css'])
    <style>
        .barcode-toast {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 400px;
            padding: 16px 20px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            transform: translateX(120%);
            transition: transform 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .barcode-toast.mostrar {
            transform: translateX(0);
        }
        .barcode-toast.success { background: #dcfce7; border-left: 5px solid #22c55e; color: #14532d; }
        .barcode-toast.error { background: #fee2e2; border-left: 5px solid #ef4444; color: #7f1d1d; }
        .barcode-toast.warning { background: #fef3c7; border-left: 5px solid #f59e0b; color: #78350f; }
        .barcode-toast .icono { font-size: 24px; }
        .barcode-toast .contenido { flex: 1; }
        .barcode-toast .titulo { font-weight: 700; font-size: 15px; margin-bottom: 2px; }
        .barcode-toast .mensaje { font-size: 13px; opacity: 0.9; }
        .barcode-toast .cerrar {
            background: none; border: none; font-size: 18px; cursor: pointer;
            opacity: 0.5; transition: opacity 0.2s;
        }
        .barcode-toast .cerrar:hover { opacity: 1; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center gap-6">
                    <a href="{{ route('dashboard') }}" class="text-xl font-bold text-blue-600">
                        🏊‍♂️ Academia + Tienda
                    </a>
                    @auth
                    <div class="hidden md:flex items-center gap-1">
                        <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50">
                            Dashboard
                        </a>
                        <div class="relative group">
                            <button class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 flex items-center gap-1">
                                👥 Usuarios ▾
                            </button>
                            <div class="absolute left-0 mt-0 w-48 bg-white rounded-md shadow-lg border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                                <a href="{{ route('personas.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">Personas</a>
                                <a href="{{ route('empleados.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">Empleados</a>
                                <a href="{{ route('alumnos.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">Alumnos</a>
                                <a href="{{ route('tarjetas.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">Tarjetas</a>
                            </div>
                        </div>

                        <div class="relative group">
                            <button class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 flex items-center gap-1">
                                🏊‍♂️ Academia ▾
                            </button>
                            <div class="absolute left-0 mt-0 w-48 bg-white rounded-md shadow-lg border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                                <a href="{{ route('academy.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">🏠 Panel Academia</a>
                                <a href="{{ route('planes.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">📋 Planes</a>
                                <a href="{{ route('grupos.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">👥 Grupos</a>
                                <a href="{{ route('inscripciones.wizard-paso1') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">📝 Nueva Inscripción</a>
                                <a href="{{ route('inscripciones.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">📑 Inscripciones</a>
                                <a href="{{ route('asistencias.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">✅ Asistencia</a>
                                <a href="{{ route('congelaciones.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">❄️ Congelaciones</a>
                                <a href="{{ route('promociones.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">🎁 Promociones</a>
                                <a href="{{ route('academy.gastos.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">💸 Gastos</a>
                            </div>
                        </div>
                        <div class="relative group">
                            <button class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 flex items-center gap-1">
                                🛒 Tienda ▾
                            </button>
                            <div class="absolute left-0 mt-0 w-52 bg-white rounded-md shadow-lg border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                                <a href="{{ route('store.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">🛒 Panel Tienda</a>
                                <a href="{{ route('ventas.pos') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">💳 Punto de Venta</a>
                                <a href="{{ route('categorias.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">🏷️ Categorías</a>
                                <a href="{{ route('productos.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">📦 Productos</a>
                                <a href="{{ route('inventario.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">📊 Inventario</a>
                                <a href="{{ route('proveedores.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">🚚 Proveedores</a>
                                <a href="{{ route('ordenes.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">📋 Órdenes de Compra</a>
                                <a href="{{ route('ventas.historial') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">🧾 Historial de Ventas</a>
                                <a href="{{ route('store.gastos.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">💸 Gastos</a>
                            </div>
                        </div>
                        <div class="relative group">
                            <button class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 flex items-center gap-1">
                                💰 Finanzas ▾
                            </button>
                            <div class="absolute left-0 mt-0 w-52 bg-white rounded-md shadow-lg border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                                <a href="{{ route('payroll.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">💵 Liquidación de Personal</a>
                                <a href="{{ route('academy.gastos.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">💸 Gastos Academia</a>
                                <a href="{{ route('store.gastos.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">💸 Gastos Tienda</a>
                            </div>
                        </div>
                        <div class="relative group">
                            <button class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 flex items-center gap-1">
                                📈 Reportes ▾
                            </button>
                            <div class="absolute left-0 mt-0 w-52 bg-white rounded-md shadow-lg border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                                <a href="{{ route('reports.academy.ingresos') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">💰 Ingresos Academia</a>
                                <a href="{{ route('reports.academy.alumnos') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">🎓 Alumnos</a>
                                <a href="{{ route('reports.academy.asistencia') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">✅ Asistencia</a>
                                <a href="{{ route('reports.academy.morosos') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">⚠️ Morosos</a>
                                <a href="{{ route('reports.academy.ocupacion') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">👥 Ocupación de Grupos</a>
                                <a href="{{ route('reports.academy.payroll') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">💵 Nómina</a>
                                <a href="{{ route('reports.store.ventas') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">🛒 Ventas Tienda</a>
                                <a href="{{ route('reports.store.top-productos') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">🏆 Top Productos</a>
                                <a href="{{ route('reports.store.stock-bajo') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">📦 Stock Bajo</a>
                            </div>
                        </div>
                        <div class="relative group">
                            <button class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 flex items-center gap-1">
                                ⚙️ Configuración ▾
                            </button>
                            <div class="absolute left-0 mt-0 w-56 bg-white rounded-md shadow-lg border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                                <a href="{{ route('reminders.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">💬 Mensajes de Recordatorio</a>
                                <a href="{{ route('backup.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">💾 Backup y Recuperación</a>
                                <hr class="my-1">
                                <a href="{{ route('perfil') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-50">👤 Mi Perfil</a>
                            </div>
                        </div>
                    </div>
                    @endauth
                </div>
                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ route('perfil') }}" class="text-sm text-gray-600 hover:text-blue-600">
                            {{ auth()->user()->person?->full_name ?? 'Usuario' }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">
                                Cerrar Sesión
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('contenido')
    </main>

    <div id="barcode-toast-container"></div>

    <script>
    (function() {
        'use strict';

        const BarcodeListener = {
            buffer: '',
            ultimoEscaneo: 0,
            timeoutEscaneo: null,
            escuchando: true,
            INTERVALO_ESCANEO: 50,
            LONGITUD_MINIMA: 5,

            init() {
                document.addEventListener('keydown', (e) => this.procesarTecla(e));
                console.log('BarcodeListener inicializado');
            },

            procesarTecla(e) {
                if (!this.escuchando) return;

                const ahora = Date.now();

                if (ahora - this.ultimoEscaneo > this.INTERVALO_ESCANEO) {
                    this.buffer = '';
                }

                this.ultimoEscaneo = ahora;

                if (e.key === 'Enter') {
                    if (this.buffer.length >= this.LONGITUD_MINIMA) {
                        this.validarCodigo(this.buffer);
                    }
                    this.buffer = '';
                    e.preventDefault();
                    return;
                }

                if (e.key.length === 1 && !e.ctrlKey && !e.altKey && !e.metaKey) {
                    this.buffer += e.key;
                }

                if (this.buffer.length > 50) {
                    this.buffer = '';
                }
            },

            async validarCodigo(codigo) {
                try {
                    const respuesta = await fetch('{{ route("api.access.validate") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ barcode: codigo, source: 'reader' })
                    });

                    const datos = await respuesta.json();
                    this.mostrarNotificacion(datos);

                } catch (error) {
                    this.mostrarNotificacion({
                        success: false,
                        type: 'error',
                        name: 'Error de Conexión',
                        message: 'No se pudo validar el código de barras',
                        sound: 'error'
                    });
                }
            },

            mostrarNotificacion(datos) {
                const container = document.getElementById('barcode-toast-container');
                const tipo = datos.success ? 'success' : (datos.type === 'warning' ? 'warning' : 'error');
                const icono = tipo === 'success' ? '✓' : (tipo === 'warning' ? '⚠' : '✗');
                const titulo = datos.name || (datos.success ? 'Acceso Permitido' : 'Acceso Denegado');

                let mensajeExtra = '';
                if (datos.additional_info) {
                    if (datos.additional_info.status === 'paused') {
                        mensajeExtra = '⏸️ En pausa hasta las ' + datos.additional_info.paused_at;
                    } else if (datos.additional_info.status === 'inside') {
                        mensajeExtra = '🟢 Dentro';
                    } else if (datos.additional_info.status === 'completed') {
                        mensajeExtra = '✅ Jornada cerrada - ' + datos.additional_info.payable_hours + 'h';
                    } else if (datos.additional_info.group) {
                        mensajeExtra = '📚 Grupo: ' + datos.additional_info.group;
                    }
                }

                const toast = document.createElement('div');
                toast.className = `barcode-toast ${tipo}`;
                toast.innerHTML = `
                    <div class="icono">${icono}</div>
                    <div class="contenido">
                        <div class="titulo">${this.escapeHtml(titulo)}</div>
                        <div class="mensaje">${this.escapeHtml(datos.message || '')}</div>
                        ${mensajeExtra ? `<div class="mensaje" style="margin-top:4px;opacity:0.7;">${this.escapeHtml(mensajeExtra)}</div>` : ''}
                    </div>
                    <button class="cerrar" onclick="this.parentElement.remove()">×</button>
                `;

                container.appendChild(toast);

                requestAnimationFrame(() => {
                    toast.classList.add('mostrar');
                });

                this.reproducirSonido(datos.sound || (datos.success ? 'success' : 'error'));

                setTimeout(() => {
                    toast.classList.remove('mostrar');
                    setTimeout(() => toast.remove(), 400);
                }, 5000);
            },

            reproducirSonido(nombreSonido) {
                try {
                    const audio = new Audio(`/sounds/${nombreSonido}.wav`);
                    audio.volume = 0.5;
                    audio.play().catch(() => {});
                } catch (e) {}
            },

            escapeHtml(texto) {
                const div = document.createElement('div');
                div.textContent = texto;
                return div.innerHTML;
            },

            pausar() { this.escuchando = false; },
            reanudar() { this.escuchando = true; }
        };

        window.BarcodeListener = BarcodeListener;

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => BarcodeListener.init());
        } else {
            BarcodeListener.init();
        }
    })();
    </script>

    @stack('scripts')
</body>
</html>
