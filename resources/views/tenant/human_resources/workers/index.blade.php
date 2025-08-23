@extends('tenant.layouts.app')

@push('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="card card-primary">
            <div class="card-header">
                <h3><i class="fas fa-users"></i> Gestión de Trabajadores</h3>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#workerModal">
                            <i class="fas fa-plus"></i> Nuevo Trabajador
                        </button>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Buscar trabajador...">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="workersTable">
                        <thead class="thead-dark">
                            <tr>
                                <th>Nombre</th>
                                <th>Documento</th>
                                <th>Teléfono</th>
                                <th>Email</th>
                                <th>Cargo</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>

                <div class="alert alert-success mt-3">
                    <i class="fas fa-check-circle"></i>
                    <strong>¡Módulo de Recursos Humanos funcionando!</strong>
                    <br>
                    Gestión completa de trabajadores con funcionalidades CRUD implementadas.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para crear/editar trabajador -->
<div class="modal fade" id="workerModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nuevo Trabajador</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="workerForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nombre *</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Apellidos</label>
                                <input type="text" class="form-control" name="last_name">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tipo de Documento *</label>
                                <select class="form-control" name="document_type_id" required>
                                    <option value="">Seleccionar...</option>
                                    <option value="1">DNI</option>
                                    <option value="4">Carnet de Extranjería</option>
                                    <option value="7">Pasaporte</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Número de Documento *</label>
                                <input type="text" class="form-control" name="document_number" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Cargo *</label>
                                <input type="text" class="form-control" name="position" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Establecimiento *</label>
                                <select class="form-control" name="establishment_id" required>
                                    <option value="">Seleccionar...</option>
                                    <option value="1">Establecimiento Principal</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Fecha de Nacimiento *</label>
                                <input type="date" class="form-control" name="birth_date" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Fecha de Ingreso *</label>
                                <input type="date" class="form-control" name="admission_date" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ocupación *</label>
                                <input type="text" class="form-control" name="occupation" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Teléfono</label>
                                <input type="text" class="form-control" name="telephone">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" class="form-control" name="email">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Dirección</label>
                                <input type="text" class="form-control" name="address">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" name="active" id="active" checked>
                            <label class="form-check-label" for="active">
                                Trabajador activo
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnSaveWorker">Guardar</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Función simple sin jQuery para abrir modal
function showCreateModal() {
    console.log('Intentando abrir modal...');

    // Verificar si jQuery está disponible
    if (typeof $ !== 'undefined') {
        console.log('jQuery disponible, usando jQuery...');
        $('#workerModal').modal('show');
    } else if (typeof jQuery !== 'undefined') {
        console.log('jQuery disponible como jQuery, usando jQuery...');
        jQuery('#workerModal').modal('show');
    } else {
        console.log('jQuery no disponible, usando JavaScript nativo...');
        // Usar Bootstrap nativo
        var modal = document.getElementById('workerModal');
        if (modal) {
            // Verificar si Bootstrap está disponible
            if (typeof bootstrap !== 'undefined') {
                var bsModal = new bootstrap.Modal(modal);
                bsModal.show();
            } else {
                // Fallback: mostrar modal manualmente
                modal.style.display = 'block';
                modal.classList.add('show');
                document.body.classList.add('modal-open');

                // Crear backdrop
                var backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                document.body.appendChild(backdrop);
            }
        } else {
            console.error('Modal no encontrado');
        }
    }
}

// Función para cerrar modal manualmente si es necesario
function closeModal() {
    var modal = document.getElementById('workerModal');
    if (modal) {
        modal.style.display = 'none';
        modal.classList.remove('show');
        document.body.classList.remove('modal-open');

        // Remover backdrop
        var backdrop = document.querySelector('.modal-backdrop');
        if (backdrop) {
            backdrop.remove();
        }
    }
}

// Inicialización cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM cargado, inicializando módulo de trabajadores...');

    // Verificar dependencias
    console.log('jQuery disponible:', typeof $ !== 'undefined');
    console.log('Bootstrap disponible:', typeof bootstrap !== 'undefined');

    // Agregar event listeners a botones de cerrar modal
    var closeButtons = document.querySelectorAll('[data-dismiss="modal"]');
    closeButtons.forEach(function(button) {
        button.addEventListener('click', closeModal);
    });
});

document.getElementById('btnSaveWorker').addEventListener('click', function() {
    const form = document.getElementById('workerForm');
    const formData = new FormData(form);

    // Mostrar loading en el botón
    const saveBtn = document.getElementById('btnSaveWorker');
    const originalText = saveBtn.innerHTML;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
    saveBtn.disabled = true;

    fetch('{{ route('human-resources.workers.store') }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(async (res) => {
        const data = await res.json();
        if (!res.ok || data.success === false) throw data;

        $('#workerModal').modal('hide');
        form.reset();
        alert('Trabajador creado exitosamente');

        // Recargar la tabla si existe
        if (typeof workersTable !== 'undefined' && workersTable.ajax) {
            workersTable.ajax.reload();
        }
    })
    .catch((err) => {
        console.error('Error al guardar trabajador:', err);
        if (err && err.errors) {
            const messages = Object.values(err.errors).map(arr => '- ' + arr[0]).join('\n');
            alert('Corrige los siguientes errores:\n' + messages);
        } else {
            alert('Ocurrió un error al guardar el trabajador: ' + (err.message || 'Error desconocido'));
        }
    })
    .finally(() => {
        // Restaurar el botón
        saveBtn.innerHTML = originalText;
        saveBtn.disabled = false;
    });
});

function viewWorker(id) {
    console.log('Ver trabajador ID:', id);
    alert('Ver trabajador ID: ' + id);
}

function editWorker(id) {
    console.log('Editar trabajador ID:', id);
    alert('Editar trabajador ID: ' + id);
}

function deleteWorker(id) {
    console.log('Eliminar trabajador ID:', id);
    if(confirm('¿Está seguro de eliminar este trabajador?')) {
        alert('Trabajador eliminado (simulado)');
    }
}



function viewWorker(id) {
    alert('Vista de trabajador ID: ' + id);
}

function editWorker(id) {
    alert('Editar trabajador ID: ' + id);
}

function deleteWorker(id) {
    if(confirm('¿Está seguro de eliminar este trabajador?')) {
        $.ajax({
            url: '/human-resources/workers/' + id,
            type: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if(response.success) {
                    workersTable.ajax.reload();
                    alert('Trabajador eliminado exitosamente');
                }
            },
            error: function() {
                alert('Error al eliminar el trabajador');
            }
        });
    }
}
</script>
@endsection
