@extends('tenant.layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-primary">
            <div class="card-header">
                <div>
                    <h4 class="card-title">Detalle del Lead</h4>
                </div>
                <ul class="header-dropdown list-inline">
                    <li>
                        <a href="{{ route('leads.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fa fa-arrow-left"></i> Volver
                        </a>
                    </li>
                    @if($lead->canBeEdited())
                        <li>
                            <a href="{{ route('leads.edit', $lead) }}" class="btn btn-sm btn-warning">
                                <i class="fa fa-edit"></i> Editar
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Información Personal -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h5 class="card-title mb-0">
                                    <i class="fa fa-user"></i> Información Personal
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="font-weight-bold">Nombre:</label><br>
                                    <span class="h5">{{ $lead->name }}</span>
                                </div>

                                <div class="mb-3">
                                    <label class="font-weight-bold">Email:</label><br>
                                    <a href="mailto:{{ $lead->email }}" class="text-primary">
                                        {{ $lead->email }}
                                    </a>
                                </div>

                                <div class="mb-3">
                                    <label class="font-weight-bold">Teléfono:</label><br>
                                    @if($lead->phone)
                                        <a href="tel:{{ $lead->phone }}" class="text-success">
                                            {{ $lead->phone }}
                                        </a>
                                    @else
                                        <span class="text-muted">No especificado</span>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <label class="font-weight-bold">Puesto/Cargo:</label><br>
                                    @if($lead->job_title)
                                        <span class="badge badge-secondary">{{ $lead->job_title }}</span>
                                    @else
                                        <span class="text-muted">No especificado</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Información Comercial -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <h5 class="card-title mb-0">
                                    <i class="fa fa-briefcase"></i> Información Comercial
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="font-weight-bold">Empresa/Marca:</label><br>
                                    @if($lead->brand_name)
                                        <span class="h6">{{ $lead->brand_name }}</span>
                                    @else
                                        <span class="text-muted">No especificado</span>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <label class="font-weight-bold">Origen:</label><br>
                                    <span class="badge badge-info badge-lg">{{ $lead->source }}</span>
                                </div>

                                <div class="mb-3">
                                    <label class="font-weight-bold">Monto del Ticket:</label><br>
                                    <span class="h5 text-primary">{{ $lead->formatted_ticket_amount }}</span>
                                </div>

                                <div class="mb-3">
                                    <label class="font-weight-bold">Estado:</label><br>
                                    <span class="badge badge-{{ $lead->status_color }} badge-lg">
                                        {{ $lead->status_name }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información de Fechas -->
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header bg-secondary text-white">
                                <h5 class="card-title mb-0">
                                    <i class="fa fa-calendar"></i> Historial del Lead
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-primary"></div>
                                            <div class="timeline-content">
                                                <h6 class="timeline-title">Lead Creado</h6>
                                                <p class="timeline-description">
                                                    {{ $lead->created_at->format('d/m/Y \a \l\a\s H:i') }}
                                                </p>
                                                <small class="text-muted">
                                                    {{ $lead->created_at->diffForHumans() }}
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-warning"></div>
                                            <div class="timeline-content">
                                                <h6 class="timeline-title">Última Actualización</h6>
                                                <p class="timeline-description">
                                                    {{ $lead->updated_at->format('d/m/Y \a \l\a\s H:i') }}
                                                </p>
                                                <small class="text-muted">
                                                    {{ $lead->updated_at->diffForHumans() }}
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Acciones Rápidas -->
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fa fa-bolt"></i> Acciones Rápidas
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <a href="mailto:{{ $lead->email }}" class="btn btn-outline-primary btn-block">
                                                <i class="fa fa-envelope fa-2x mb-2"></i><br>
                                                Enviar Email
                                            </a>
                                        </div>
                                    </div>
                                    @if($lead->phone)
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <a href="tel:{{ $lead->phone }}" class="btn btn-outline-success btn-block">
                                                <i class="fa fa-phone fa-2x mb-2"></i><br>
                                                Llamar
                                            </a>
                                        </div>
                                    </div>
                                    @endif
                                    @if($lead->canBeEdited())
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            @if($lead->status !== 'won')
                                            <form method="POST" action="{{ route('leads.update', $lead) }}" style="display: inline;">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="name" value="{{ $lead->name }}">
                                                <input type="hidden" name="email" value="{{ $lead->email }}">
                                                <input type="hidden" name="phone" value="{{ $lead->phone }}">
                                                <input type="hidden" name="job_title" value="{{ $lead->job_title }}">
                                                <input type="hidden" name="source" value="{{ $lead->source }}">
                                                <input type="hidden" name="brand_name" value="{{ $lead->brand_name }}">
                                                <input type="hidden" name="ticket_amount" value="{{ $lead->ticket_amount }}">
                                                <input type="hidden" name="status" value="won">
                                                <button type="submit" class="btn btn-outline-success btn-block"
                                                        onclick="return confirm('¿Marcar este lead como ganado?')">
                                                    <i class="fa fa-trophy fa-2x mb-2"></i><br>
                                                    Marcar Ganado
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            @if($lead->status !== 'lost')
                                            <form method="POST" action="{{ route('leads.update', $lead) }}" style="display: inline;">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="name" value="{{ $lead->name }}">
                                                <input type="hidden" name="email" value="{{ $lead->email }}">
                                                <input type="hidden" name="phone" value="{{ $lead->phone }}">
                                                <input type="hidden" name="job_title" value="{{ $lead->job_title }}">
                                                <input type="hidden" name="source" value="{{ $lead->source }}">
                                                <input type="hidden" name="brand_name" value="{{ $lead->brand_name }}">
                                                <input type="hidden" name="ticket_amount" value="{{ $lead->ticket_amount }}">
                                                <input type="hidden" name="status" value="lost">
                                                <button type="submit" class="btn btn-outline-danger btn-block"
                                                        onclick="return confirm('¿Marcar este lead como perdido?')">
                                                    <i class="fa fa-times-circle fa-2x mb-2"></i><br>
                                                    Marcar Perdido
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Botones de navegación -->
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="text-right">
                            @if($lead->canBeEdited())
                                <a href="{{ route('leads.edit', $lead) }}" class="btn btn-warning">
                                    <i class="fa fa-edit"></i> Editar Lead
                                </a>
                            @endif
                            <a href="{{ route('leads.index') }}" class="btn btn-secondary">
                                <i class="fa fa-list"></i> Ver Todos los Leads
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.timeline-item {
    position: relative;
    padding: 20px;
}

.timeline-marker {
    position: absolute;
    left: -15px;
    top: 25px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.timeline-content {
    margin-left: 10px;
}

.timeline-title {
    margin-bottom: 5px;
    color: #333;
}

.timeline-description {
    margin-bottom: 5px;
    color: #666;
}

.badge-lg {
    font-size: 0.9em;
    padding: 8px 12px;
}
</style>
@endsection