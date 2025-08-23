@extends('tenant.layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-primary">
            <div class="card-header">
                <div>
                    <h4 class="card-title">Editar Lead: {{ $lead->name }}</h4>
                </div>
                <ul class="header-dropdown list-inline">
                    <li>
                        <a href="{{ route('leads.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fa fa-arrow-left"></i> Volver
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('leads.show', $lead) }}" class="btn btn-sm btn-info">
                            <i class="fa fa-eye"></i> Ver
                        </a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('leads.update', $lead) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <!-- Información Personal -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Información Personal</h5>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="name">Nombre <span class="text-danger">*</span></label>
                                        <input type="text" 
                                               class="form-control @error('name') is-invalid @enderror" 
                                               id="name" 
                                               name="name" 
                                               value="{{ old('name', $lead->name) }}" 
                                               placeholder="Nombre completo del lead" 
                                               required>
                                        @error('name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="email">Email <span class="text-danger">*</span></label>
                                        <input type="email" 
                                               class="form-control @error('email') is-invalid @enderror" 
                                               id="email" 
                                               name="email" 
                                               value="{{ old('email', $lead->email) }}" 
                                               placeholder="correo@ejemplo.com" 
                                               required>
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="phone">Teléfono</label>
                                        <input type="text" 
                                               class="form-control @error('phone') is-invalid @enderror" 
                                               id="phone" 
                                               name="phone" 
                                               value="{{ old('phone', $lead->phone) }}" 
                                               placeholder="999 999 999">
                                        @error('phone')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="job_title">Puesto/Cargo</label>
                                        <input type="text" 
                                               class="form-control @error('job_title') is-invalid @enderror" 
                                               id="job_title" 
                                               name="job_title" 
                                               value="{{ old('job_title', $lead->job_title) }}" 
                                               placeholder="Gerente, Director, etc.">
                                        @error('job_title')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Información Comercial -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Información Comercial</h5>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="brand_name">Empresa/Marca</label>
                                        <input type="text" 
                                               class="form-control @error('brand_name') is-invalid @enderror" 
                                               id="brand_name" 
                                               name="brand_name" 
                                               value="{{ old('brand_name', $lead->brand_name) }}" 
                                               placeholder="Nombre de la empresa">
                                        @error('brand_name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="source">Origen <span class="text-danger">*</span></label>
                                        <select class="form-control @error('source') is-invalid @enderror" 
                                                id="source" 
                                                name="source" 
                                                required>
                                            <option value="">Seleccionar origen...</option>
                                            @foreach($sources as $key => $source)
                                                <option value="{{ $key }}" {{ old('source', $lead->source) == $key ? 'selected' : '' }}>
                                                    {{ $source }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('source')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="ticket_amount">Monto del Ticket (S/)</label>
                                        <input type="number" 
                                               step="0.01" 
                                               min="0" 
                                               class="form-control @error('ticket_amount') is-invalid @enderror" 
                                               id="ticket_amount" 
                                               name="ticket_amount" 
                                               value="{{ old('ticket_amount', $lead->ticket_amount) }}" 
                                               placeholder="0.00">
                                        @error('ticket_amount')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        <small class="form-text text-muted">
                                            Monto estimado del producto o cotización
                                        </small>
                                    </div>

                                    <div class="form-group">
                                        <label for="status">Estado <span class="text-danger">*</span></label>
                                        <select class="form-control @error('status') is-invalid @enderror" 
                                                id="status" 
                                                name="status" 
                                                required
                                                @if(!$lead->canBeEdited()) disabled @endif>
                                            @foreach($statuses as $key => $status)
                                                <option value="{{ $key }}" {{ old('status', $lead->status) == $key ? 'selected' : '' }}>
                                                    {{ $status }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('status')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        @if(!$lead->canBeEdited())
                                            <small class="form-text text-warning">
                                                <i class="fa fa-exclamation-triangle"></i>
                                                Este lead ya ha sido finalizado y no se puede modificar el estado.
                                            </small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Información del registro -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card bg-light">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Información del Registro</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <strong>Creado:</strong><br>
                                            {{ $lead->created_at->format('d/m/Y H:i') }}
                                        </div>
                                        <div class="col-md-4">
                                            <strong>Última actualización:</strong><br>
                                            {{ $lead->updated_at->format('d/m/Y H:i') }}
                                        </div>
                                        <div class="col-md-4">
                                            <strong>Estado actual:</strong><br>
                                            <span class="badge badge-{{ $lead->status_color }}">
                                                {{ $lead->status_name }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botones de acción -->
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="form-group text-right">
                                <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                                    <i class="fa fa-times"></i> Cancelar
                                </button>
                                @if($lead->canBeEdited())
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-save"></i> Actualizar Lead
                                    </button>
                                @else
                                    <span class="text-muted">
                                        <i class="fa fa-lock"></i> Lead finalizado - Solo lectura
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Validación adicional en el frontend
        $('form').on('submit', function(e) {
            var email = $('#email').val();
            var name = $('#name').val();
            var source = $('#source').val();
            
            if (!name.trim()) {
                e.preventDefault();
                alert('El nombre es obligatorio');
                $('#name').focus();
                return false;
            }
            
            if (!email.trim()) {
                e.preventDefault();
                alert('El email es obligatorio');
                $('#email').focus();
                return false;
            }
            
            if (!source.trim()) {
                e.preventDefault();
                alert('El origen es obligatorio');
                $('#source').focus();
                return false;
            }
        });

        // Formatear automáticamente el monto
        $('#ticket_amount').on('input', function() {
            var value = $(this).val();
            if (value) {
                $(this).val(parseFloat(value).toFixed(2));
            }
        });

        // Advertencia al cambiar estado a finalizado
        $('#status').on('change', function() {
            var selectedValue = $(this).val();
            if (selectedValue === 'won' || selectedValue === 'lost') {
                if (!confirm('¿Estás seguro de marcar este lead como finalizado? No podrás editarlo después.')) {
                    $(this).val('{{ $lead->status }}');
                }
            }
        });
    });
</script>
@endsection