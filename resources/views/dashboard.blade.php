@extends('layouts.app')

@section('titulo', 'Dashboard')

@section('contenido')
@php
    use App\Models\Core\CashSession;
    use App\Services\Core\CashService;
    use App\Services\Core\DashboardService;

    $kpis = DashboardService::getKpis();
    $cumpleanios = DashboardService::getCumpleaniosProximos();
    $proximosVencer = DashboardService::getProximosAVencer();
    $personalDentro = DashboardService::getPersonalDentro();
    $discrepanciasPendientes = DashboardService::getDiscrepanciasPendientes();
    $cierresForzados = DashboardService::getCierresForzados();

    $servicioCaja = new CashService();
    $sesionCajaActiva = CashSession::with('operator.person')->where('status', 'open')->first();
@endphp
<div class="space-y-6">
    <h1 class="text-3xl font-bold text-gray-800">Dashboard Consolidado</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500">
            <h3 class="text-gray-500 text-sm font-medium">Alumnos Activos</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $kpis['alumnos_activos'] }}</p>
            <p class="text-xs text-gray-500 mt-1">Inscripciones activas</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500">
            <h3 class="text-gray-500 text-sm font-medium">Ingresos del Mes</h3>
            <p class="text-3xl font-bold text-green-600 mt-2">${{ number_format($kpis['ingresos_totales_mes'], 2) }}</p>
            <p class="text-xs text-gray-500 mt-1">Academia ${{ number_format($kpis['ingresos_academy_mes'], 2) }} · Tienda ${{ number_format($kpis['ingresos_store_mes'], 2) }}</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-yellow-500">
            <h3 class="text-gray-500 text-sm font-medium">Tasa de Asistencia</h3>
            <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $kpis['tasa_asistencia'] }}%</p>
            <p class="text-xs text-gray-500 mt-1">Últimos 30 días</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-orange-500">
            <h3 class="text-gray-500 text-sm font-medium">Caja Actual</h3>
            @if($sesionCajaActiva)
            <p class="text-3xl font-bold text-green-600 mt-2">Abierta</p>
            <p class="text-xs text-gray-500 mt-1">{{ $sesionCajaActiva->operator?->person?->full_name }}</p>
            @else
            <p class="text-3xl font-bold text-gray-800 mt-2">Cerrada</p>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="text-gray-500 text-sm font-medium mb-3">💰 Caja</h3>
            @if($sesionCajaActiva)
            <p class="text-sm text-gray-700 mb-4">
                Sesión <strong>#{{ $sesionCajaActiva->id }}</strong> abierta por
                {{ $sesionCajaActiva->operator?->person?->full_name ?? 'N/A' }}.
            </p>
            <div class="flex flex-wrap gap-2">
                <x-boton href="{{ route('caja.estado') }}" tipo="primario">Ver Estado</x-boton>
                <x-boton href="{{ route('caja.cierre', $sesionCajaActiva) }}" tipo="peligro">Cerrar Caja</x-boton>
                <x-boton href="{{ route('caja.detalle', $sesionCajaActiva) }}" tipo="blanco">Detalle</x-boton>
            </div>
            @else
            <p class="text-sm text-gray-700 mb-4">No hay una sesión de caja abierta.</p>
            <x-boton href="{{ route('caja.apertura') }}" tipo="exito">Abrir Caja</x-boton>
            @endif
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="text-gray-500 text-sm font-medium mb-3">⚠️ Discrepancias Pendientes</h3>
            @if(auth()->user()->esAdmin() && $discrepanciasPendientes->count() > 0)
            <p class="text-3xl font-bold text-yellow-600 mb-4">{{ $discrepanciasPendientes->count() }}</p>
            <x-boton href="{{ route('caja.discrepancias') }}" tipo="purple">Revisar Discrepancias</x-boton>
            @else
            <p class="text-sm text-gray-500">Sin discrepancias pendientes de revisión.</p>
            @endif
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="text-gray-500 text-sm font-medium mb-3">🔒 Cierres Forzados Recientes</h3>
            @forelse($cierresForzados as $cierre)
            <div class="flex justify-between items-center border-b border-gray-100 py-2 last:border-0">
                <div>
                    <p class="text-sm text-gray-800 font-medium">Sesión #{{ $cierre->id }}</p>
                    <p class="text-xs text-gray-500">{{ $cierre->closed_at?->format('d/m/Y H:i') }}</p>
                </div>
                <span class="text-xs text-red-600">${{ number_format($cierre->discrepancy ?? 0, 2) }}</span>
            </div>
            @empty
            <p class="text-sm text-gray-500">Sin cierres forzados recientes.</p>
            @endforelse
            @if($cierresForzados->isNotEmpty())
            <div class="mt-3">
                <x-boton href="{{ route('caja.historial', ['filtro' => 'forzados']) }}" tipo="blanco">Ver todos</x-boton>
            </div>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-orange-400">
            <h3 class="text-sm font-medium text-gray-500">Últimos Gastos Academia</h3>
            @php
                $ultimosGastosAcademy = \App\Models\Academy\AcademyOperationalExpense::orderBy('expense_date', 'desc')->limit(3)->get();
            @endphp
            @forelse($ultimosGastosAcademy as $gasto)
                <p class="text-sm flex justify-between mt-1">
                    <span>{{ $gasto->category }}: {{ \Illuminate\Support\Str::limit($gasto->description, 20) }}</span>
                    <span class="font-mono">${{ number_format($gasto->amount, 2) }}</span>
                </p>
            @empty
                <p class="text-sm text-gray-400 mt-1">Sin gastos recientes</p>
            @endforelse
            <div class="mt-2">
                <x-boton href="{{ route('academy.gastos.index') }}" tipo="blanco">Ver todos</x-boton>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-purple-400">
            <h3 class="text-sm font-medium text-gray-500">Últimos Gastos Tienda</h3>
            @php
                $ultimosGastosStore = \App\Models\Store\StoreOperationalExpense::orderBy('expense_date', 'desc')->limit(3)->get();
            @endphp
            @forelse($ultimosGastosStore as $gasto)
                <p class="text-sm flex justify-between mt-1">
                    <span>{{ $gasto->category }}: {{ \Illuminate\Support\Str::limit($gasto->description, 20) }}</span>
                    <span class="font-mono">${{ number_format($gasto->amount, 2) }}</span>
                </p>
            @empty
                <p class="text-sm text-gray-400 mt-1">Sin gastos recientes</p>
            @endforelse
            <div class="mt-2">
                <x-boton href="{{ route('store.gastos.index') }}" tipo="blanco">Ver todos</x-boton>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-green-400">
            <h3 class="text-sm font-medium text-gray-500">Últimos Pagos a Personal</h3>
            @php
                $ultimosPagos = \App\Models\Core\PayrollRecord::with('employee.person')->orderBy('paid_at', 'desc')->limit(3)->get();
            @endphp
            @forelse($ultimosPagos as $pago)
                <p class="text-sm flex justify-between mt-1">
                    <span>{{ $pago->employee?->person?->full_name }}</span>
                    <span class="font-mono font-bold text-green-700">${{ number_format($pago->amount_paid, 2) }}</span>
                </p>
            @empty
                <p class="text-sm text-gray-400 mt-1">Sin pagos recientes</p>
            @endforelse
            <div class="mt-2">
                <x-boton href="{{ route('payroll.index') }}" tipo="blanco">Ver todos</x-boton>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-blue-400">
            <h3 class="text-sm font-medium text-gray-500">🎂 Cumpleaños próximos (7 días)</h3>
            @forelse($cumpleanios as $cumple)
                <p class="text-sm flex justify-between mt-1">
                    <span>{{ $cumple['name'] }} <span class="text-xs text-gray-400">({{ $cumple['age'] }} años)</span></span>
                    @if($cumple['whatsapp'])
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $cumple['whatsapp']) }}" target="_blank" class="text-green-600 text-xs font-medium">WhatsApp</a>
                    @endif
                </p>
            @empty
                <p class="text-sm text-gray-400 mt-1">Sin cumpleaños próximos</p>
            @endforelse
        </div>

        <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-red-400">
            <h3 class="text-sm font-medium text-gray-500">⏳ Inscripciones por vencer (7 días)</h3>
            @forelse($proximosVencer as $vencer)
                <p class="text-sm flex justify-between mt-1">
                    <span>{{ $vencer['name'] }}</span>
                    <span class="text-xs text-red-600 font-medium">{{ $vencer['days_remaining'] }} días</span>
                </p>
            @empty
                <p class="text-sm text-gray-400 mt-1">Sin vencimientos próximos</p>
            @endforelse
        </div>

        <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-teal-400">
            <h3 class="text-sm font-medium text-gray-500">🕐 Personal dentro de la instalación</h3>
            @forelse($personalDentro as $p)
                <p class="text-sm flex justify-between mt-1">
                    <span>{{ $p['name'] }}</span>
                    <span class="text-xs text-gray-400">{{ $p['entry_time'] }} · {{ $p['role'] }}</span>
                </p>
            @empty
                <p class="text-sm text-gray-400 mt-1">Nadie dentro actualmente</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">📈 Reportes y Análisis</h2>
        <div class="flex flex-wrap gap-2">
            <x-boton href="{{ route('reports.academy.ingresos') }}" tipo="primario">Ingresos Academia</x-boton>
            <x-boton href="{{ route('reports.academy.alumnos') }}" tipo="secundario">Alumnos</x-boton>
            <x-boton href="{{ route('reports.academy.asistencia') }}" tipo="secundario">Asistencia</x-boton>
            <x-boton href="{{ route('reports.academy.morosos') }}" tipo="peligro">Morosos</x-boton>
            <x-boton href="{{ route('reports.academy.ocupacion') }}" tipo="secundario">Ocupación</x-boton>
            <x-boton href="{{ route('reports.academy.payroll') }}" tipo="secundario">Nómina</x-boton>
            <x-boton href="{{ route('reports.store.ventas') }}" tipo="primario">Ventas Tienda</x-boton>
            <x-boton href="{{ route('reports.store.top-productos') }}" tipo="secundario">Top Productos</x-boton>
            <x-boton href="{{ route('reports.store.stock-bajo') }}" tipo="peligro">Stock Bajo</x-boton>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Módulos del Sistema</h2>
        <div class="flex gap-4">
            <a href="{{ route('academy.index') }}"
                class="flex-1 bg-blue-50 hover:bg-blue-100 text-blue-700 p-4 rounded-lg text-center font-medium transition">
                Academia de Natación
            </a>
            <a href="{{ route('store.index') }}"
                class="flex-1 bg-green-50 hover:bg-green-100 text-green-700 p-4 rounded-lg text-center font-medium transition">
                Tienda (POS)
            </a>
        </div>
    </div>
</div>
@endsection
