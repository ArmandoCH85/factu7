@extends('tenant.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-users"></i> Gestión de Trabajadores
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-primary" onclick="createWorker()">
                            <i class="fas fa-plus"></i> Nuevo Trabajador
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="workersTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Documento</th>
                                    <th>Cargo</th>
                                    <th>Establecimiento</th>
                                    <th>Fecha Ingreso</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be loaded via AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para crear/editar trabajador -->
<div class="modal fade" id="workerModal" tabindex="-1" role="dialog" aria-labelledby="workerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="workerModalLabel">Nuevo Trabajador</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="workerForm" method="post">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="modal-body">
                    <input type="hidden" id="worker_id" name="id">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="worker_name">Nombre Completo <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="worker_name" name="name" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="worker_document_type_id">Tipo Documento <span class="text-danger">*</span></label>
                                <select class="form-control" id="worker_document_type_id" name="document_type_id" required>
                                    <option value="">-- Seleccionar --</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="worker_document_number">Número Documento <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="worker_document_number" name="document_number" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="worker_position">Cargo <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="worker_position" name="position" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="worker_establishment_id">Establecimiento <span class="text-danger">*</span></label>
                                <select class="form-control" id="worker_establishment_id" name="establishment_id" required>
                                    <option value="">-- Seleccionar --</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="worker_birth_date">Fecha Nacimiento <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="worker_birth_date" name="birth_date" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="worker_admission_date">Fecha Ingreso <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="worker_admission_date" name="admission_date" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="worker_occupation">Ocupación <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="worker_occupation" name="occupation" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="worker_email">Email</label>
                                <input type="email" class="form-control" id="worker_email" name="email">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="worker_telephone">Teléfono</label>
                                <input type="text" class="form-control" id="worker_telephone" name="telephone">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="worker_address">Dirección</label>
                        <textarea class="form-control" id="worker_address" name="address" rows="2"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="hidden" name="active" value="0">
                            <input type="checkbox" class="custom-control-input" id="worker_active" name="active" value="1" checked>
                            <label class="custom-control-label" for="worker_active">Activo</label>
                            <div class="invalid-feedback d-block"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // CSRF global
    const csrfToken = $('meta[name="csrf-token"]').attr('content') || $('#workerForm input[name="_token"]').val();
    if (csrfToken) {
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': csrfToken } });
    }

    // Inicializar
    loadWorkers();
    loadDocumentTypes();
    loadEstablishments();

    // Funciones globales
    window.createWorker = createWorker;
    window.editWorker = editWorker;
    window.deleteWorker = deleteWorker;
    window.manageSchedules = manageSchedules;

    // Envío del formulario
    $('#workerForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const id = $('#worker_id').val();
        const url = id ? `/human-resources/workers/${id}` : '/human-resources/workers';
        
        if (id) formData.append('_method', 'PUT');
        
        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    $('#workerModal').modal('hide');
                    showSuccess(response.message);
                    loadWorkers();
                    resetWorkerForm();
                } else {
                    showError(response.message || 'Error al procesar la solicitud');
                }
            },
            error: function(xhr) {
                handleFormErrors(xhr, '#workerForm');
            }
        });
    });

    function loadWorkers() {
        $.ajax({
            url: '/human-resources/workers/data',
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    const tbody = $('#workersTable tbody');
                    tbody.empty();
                    
                    response.data.forEach(function(worker) {
                        const statusBadge = worker.active ? 
                            '<span class="badge badge-success">Activo</span>' : 
                            '<span class="badge badge-secondary">Inactivo</span>';
                        
                        const row = `
                            <tr>
                                <td>${worker.name}</td>
                                <td>${worker.document_number || '-'}</td>
                                <td>${worker.position || '-'}</td>
                                <td>${worker.establishment_name}</td>
                                <td>${worker.admission_date}</td>
                                <td>${statusBadge}</td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="editWorker(${worker.id})" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning" onclick="manageSchedules(${worker.id})" title="Horarios">
                                        <i class="fas fa-clock"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick='deleteWorker(${worker.id}, ${JSON.stringify(worker.name)})' title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                        tbody.append(row);
                    });
                }
            },
            error: function(xhr) {
                showError('Error al cargar los trabajadores');
            }
        });
    }

    function createWorker() {
        resetWorkerForm();
        $('#workerModalLabel').text('Nuevo Trabajador');
        $('#workerModal').modal('show');
    }

    function editWorker(id) {
        $.ajax({
            url: `/human-resources/workers/${id}`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    const worker = response.data;
                    $('#worker_id').val(worker.id);
                    $('#worker_name').val(worker.name);
                    $('#worker_document_type_id').val(worker.document_type_id);
                    $('#worker_document_number').val(worker.document_number);
                    $('#worker_position').val(worker.position);
                    $('#worker_establishment_id').val(worker.establishment_id);
                    $('#worker_birth_date').val(worker.birth_date);
                    $('#worker_admission_date').val(worker.admission_date);
                    $('#worker_occupation').val(worker.occupation);
                    $('#worker_email').val(worker.email);
                    $('#worker_telephone').val(worker.telephone);
                    $('#worker_address').val(worker.address);
                    $('#worker_active').prop('checked', worker.active);
                    $('#workerModalLabel').text('Editar Trabajador');
                    $('#workerModal').modal('show');
                }
            },
            error: function(xhr) {
                showError('Error al cargar los datos del trabajador');
            }
        });
    }

    function deleteWorker(id, name) {
        if (confirm(`¿Estás seguro de eliminar al trabajador "${name}"?`)) {
            $.ajax({
                url: `/human-resources/workers/${id}`,
                method: 'POST',
                data: { _method: 'DELETE', _token: csrfToken },
                success: function(response) {
                    if (response.success) {
                        showSuccess(response.message);
                        loadWorkers();
                    }
                },
                error: function(xhr) {
                    showError((xhr.responseJSON || {}).message || 'Error al eliminar el trabajador');
                }
            });
        }
    }

    function manageSchedules(id) {
        // TODO: Implementar modal de gestión de horarios
        showInfo('Funcionalidad de horarios en desarrollo');
    }

    function loadDocumentTypes() {
        // Cargar desde endpoint existente o crear uno específico
        const select = $('#worker_document_type_id');
        select.empty().append('<option value="">-- Seleccionar --</option>');
        
        // Por ahora, opciones básicas - se puede mejorar con endpoint
        select.append('<option value="1">DNI</option>');
        select.append('<option value="2">Carnet de Extranjería</option>');
        select.append('<option value="3">Pasaporte</option>');
    }

    function loadEstablishments() {
        // Cargar desde endpoint existente o crear uno específico
        const select = $('#worker_establishment_id');
        select.empty().append('<option value="">-- Seleccionar --</option>');
        
        // Por ahora, opciones básicas - se puede mejorar con endpoint
        select.append('<option value="1">Establecimiento Principal</option>');
    }

    function resetWorkerForm() {
        $('#workerForm')[0].reset();
        $('#worker_id').val('');
        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').text('');
    }

    function handleFormErrors(xhr, formSelector) {
        if (xhr.status === 422) {
            const errors = xhr.responseJSON.errors;
            $(formSelector + ' .form-control').removeClass('is-invalid');
            $(formSelector + ' .invalid-feedback').text('');
            
            Object.keys(errors).forEach(function(field) {
                const input = $(formSelector + ' [name="' + field + '"]');
                input.addClass('is-invalid');
                input.siblings('.invalid-feedback').text(errors[field][0]);
            });
        } else {
            showError((xhr.responseJSON || {}).message || 'Error al procesar la solicitud');
        }
    }

    function showSuccess(message) {
        // Implementar notificación de éxito
        alert('Éxito: ' + message);
    }

    function showError(message) {
        // Implementar notificación de error
        alert('Error: ' + message);
    }

    function showInfo(message) {
        // Implementar notificación de información
        alert('Info: ' + message);
    }
});
</script>
@endpush
