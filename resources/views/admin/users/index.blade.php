@extends('layouts.admin')

@section('title', 'Gestión de Usuarios - Admin Forge3D')
@section('page_title', 'Administración de Usuarios y Roles')

@section('admin_content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex items-center gap-2 max-w-sm w-full">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar por nombre o correo..." class="w-full bg-slate-900 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-cyan-500">
            <button type="submit" class="px-3 py-2 rounded-xl bg-slate-800 text-white font-semibold text-xs border border-slate-700">Buscar</button>
        </form>
    </div>

    <div class="glass-panel rounded-2xl border border-slate-800 overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-900/80 text-slate-400 border-b border-slate-800 font-mono text-[10px] uppercase">
                        <th class="py-3 px-4">Usuario</th>
                        <th class="py-3 px-4">Contacto & Ubicación</th>
                        <th class="py-3 px-4">Rol</th>
                        <th class="py-3 px-4">Pedidos Estándar</th>
                        <th class="py-3 px-4">Encargos 3D</th>
                        <th class="py-3 px-4">Consentimiento RGPD</th>
                        <th class="py-3 px-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-900/40 transition">
                            <td class="py-3 px-4">
                                <div class="font-bold text-white">{{ $u->name }}</div>
                                <div class="text-[10px] text-cyan-400">{{ $u->email }}</div>
                            </td>
                            <td class="py-3 px-4 text-slate-300">
                                <div>{{ $u->phone ?: 'Sin teléfono' }}</div>
                                <div class="text-[10px] text-slate-500">{{ $u->city ?: 'Ciudad no indicada' }}</div>
                            </td>
                            <td class="py-3 px-4">
                                @if($u->isAdmin())
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-violet-950 text-violet-300 border border-violet-500/30">Administrador</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-900 text-slate-400 border border-slate-800">Cliente</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-mono font-bold text-white">{{ $u->orders_count }}</td>
                            <td class="py-3 px-4 font-mono font-bold text-cyan-400">{{ $u->custom_orders_count }}</td>
                            <td class="py-3 px-4 text-slate-400 font-mono text-[10px]">
                                {{ $u->rgpd_accepted_at ? $u->rgpd_accepted_at->format('d/m/Y') : 'Aceptado' }}
                            </td>
                            <td class="py-3 px-4 text-right space-x-2">
                                @if($u->id !== auth()->id())
                                    <form action="{{ route('admin.users.toggle_admin', $u->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-xs font-semibold {{ $u->isAdmin() ? 'text-amber-400 hover:text-amber-300' : 'text-violet-400 hover:text-violet-300' }}">
                                            {{ $u->isAdmin() ? 'Degradar a Cliente' : 'Hacer Admin' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-400 hover:text-rose-300">Eliminar</button>
                                    </form>
                                @else
                                    <span class="text-[10px] text-slate-500 italic">Sesión actual</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-500 text-xs">No se encontraron usuarios.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-800">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
