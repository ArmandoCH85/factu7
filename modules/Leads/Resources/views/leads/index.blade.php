@extends('tenant.layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-primary">
            <div class="card-header">
                <div>
                    <h4 class="card-title">Gestión de Leads</h4>
                </div>
                <ul class="header-dropdown list-inline">
                    <li>
                        <a href="{{ route('leads.create') }}" class="btn btn-sm btn-success">
                            <i class="fa fa-plus"></i> Nuevo Lead
                        </a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <!-- Filtros -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <form method="GET" action="{{ route('leads.index') }}">
                            <div class="form-group">
                                <label for="search">Buscar:</label>
                                <input type="text" class="form-control form-control-sm" name="search" 
                                       value="{{ request('search') }}" placeholder="Nombre, email o empresa...">
                            </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="status">Estado:</label>
                            <select class="form-control form-control-sm" name="status">
                                <option value="">Todos los estados</option>
                                @foreach(\App\Models\Tenant\Lead::$statuses as $key => $status)
                                    <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="source">Origen:</label>
                            <select class="form-control form-control-sm" name="source">
                                <option value="">Todos los orígenes</option>
                                @foreach(\App\Models\Tenant\Lead::$sources as $key => $source)
                                    <option value="{{ $key }}" {{ request('source') == $key ? 'selected' : '' }}>
                                        {{ $source }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>&nbsp;</label><br>
                            <button type="submit" class="btn btn-sm btn-primary">
                                <i class="fa fa-search"></i> Filtrar
                            </button>
                            <a href="{{ route('leads.index') }}" class="btn btn-sm btn-secondary">
                                <i class="fa fa-times"></i> Limpiar
                            </a>
                        </div>
                        </form>
                    </div>
                </div>

                <!-- Estadísticas -->
                <div class="row mb-3">
                    <div class="col-md-2">
                        <div class="card bg-info text-white text-center">
                            <div class="card-body">
                                <h5>{{ $leads->total() }}</h5>
                                <small>Total Leads</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-primary text-white text-center">
                            <div class="card-body">
                                <h5>{{ $leads->where('status', 'new')->count() }}</h5>
                                <small>Nuevos</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-warning text-white text-center">
                            <div class="card-body">
                                <h5>{{ $leads->where('status', 'contacted')->count() }}</h5>
                                <small>Contactados</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-secondary text-white text-center">
                            <div class="card-body">
                                <h5>{{ $leads->where('status', 'qualified')->count() }}</h5>
                                <small>Calificados</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-success text-white text-center">
                            <div class="card-body">
                                <h5>{{ $leads->where('status', 'won')->count() }}</h5>
                                <small>Ganados</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-danger text-white text-center">
                            <div class="card-body">
                                <h5>{{ $leads->where('status', 'lost')->count() }}</h5>
                                <small>Perdidos</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla de leads -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Teléfono</th>
                                <th>Empresa</th>
                                <th>Origen</th>
                                <th>Ticket</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($leads as $lead)
                                <tr>
                                    <td>
                                        <strong>{{ $lead->name }}</strong>
                                        @if($lead->job_title)
                                            <br><small class="text-muted">{{ $lead->job_title }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $lead->email }}</td>
                                    <td>{{ $lead->phone ?: '-' }}</td>
                                    <td>{{ $lead->brand_name ?: '-' }}</td>
                                    <td>
                                        <span class="badge badge-info">{{ $lead->source }}</span>
                                    </td>
                                    <td>{{ $lead->formatted_ticket_amount }}</td>
                                    <td>
                                        <span class="badge badge-{{ $lead->status_color }}">
                                            {{ $lead->status_name }}
                                        </span>
                                    </td>
                                    <td>{{ $lead->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('leads.show', $lead) }}" 
                                               class="btn btn-info btn-sm" title="Ver">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            @if($lead->canBeEdited())
                                                <a href="{{ route('leads.edit', $lead) }}" 
                                                   class="btn btn-warning btn-sm" title="Editar">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                            @endif
                                            <form method="POST" action="{{ route('leads.destroy', $lead) }}" 
                                                  style="display: inline;" 
                                                  onsubmit="return confirm('¿Estás seguro de eliminar este lead?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Eliminar">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">
                                        <div class="alert alert-info">
                                            <i class="fa fa-info-circle"></i>
                                            No hay leads registrados. 
                                            <a href="{{ route('leads.create') }}">Crear el primero</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                @if($leads->hasPages())
                    <div class="d-flex justify-content-center">
                        {{ $leads->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Actualizar estadísticas en tiempo real si es necesario
        // Aquí se pueden agregar funcionalidades adicionales con JavaScript
    });
</script>
@endsection