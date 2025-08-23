@extends('tenant.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clock"></i> Control de Asistencia
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-success" onclick="quickEntry()">
                            <i class="fas fa-sign-in-alt"></i> Marcar Entrada
                        </button>
                        <button type="button" class="btn btn-warning" onclick="quickDeparture()">
                            <i class="fas fa-sign-out-alt"></i> Marcar Salida
                        </button>
                        <button type="button" class="btn btn-primary" onclick="createAttendance()">
                            <i class="fas fa-plus"></i> Registrar Asistencia
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filtros -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label for="filter_worker">Trabajador:</label>
                            <select class="form-control" id="filter_worker">
                                <option value="">-- Todos --</option>
                                @foreach($workers as $worker)
                                    <option value="{{ $worker->id }}">{{ $worker->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="filter_from_date">Desde:</label>
                            <input type="date" class="form-control" id="filter_from_date">
                        </div>
                        <div class="col-md-2">
                            <label for="filter_to_date">Hasta:</label>
                            <input type="date" class="form-control" id="filter_to_date">
                        </div>
                        <div class="col-md-2">
                            <label for="filter_status">Estado:</label>
                            <select class="form-control" id="filter_status">
                                <option value="">-- Todos --</option>
                                <option value="Puntual">Puntual</option>
                                <option value="Tardanza">Tardanza</option>
                                <option value="Ausente">Ausente</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>&nbsp;</label>
                            <div>
                                <button type="button" class="btn btn-info" onclick="applyFilters()">
                                    <i class="fas fa-search"></i> Filtrar
                                </button>
                                <button type="button" class="btn btn-secondary" onclick="clearFilters()">
                                    <i class="fas fa-times"></i> Limpiar
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="attendancesTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Trabajador</th>
                                    <th>Fecha</th>
                                    <th>Entrada</th>
                                    <th>Salida</th>
                                    <th>Almuerzo Entrada</th>
                                    <th>Almuerzo Salida</th>
                                    <th>Estado</th>
                                    <th>Observaciones</th>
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

<!-- Modal para registrar asistencia -->
<div class="modal fade" id="attendanceModal" tabindex="-1" role="dialog" aria-labelledby="attendanceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="attendanceModalLabel">Registrar Asistencia</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="attendanceForm" method="post">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="modal-body">
                    <input type="hidden" id="attendance_id" name="id">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="attendance_worker_id">Trabajador <span class="text-danger">*</span></label>
                                <select class="form-control" id="attendance_worker_id" name="worker_id" required>
                                    <option value="">-- Seleccionar --</option>
                                    @foreach($workers as $worker)
                                        <option value="{{ $worker->id }}">{{ $worker->name }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="attendance_date">Fecha <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="attendance_date" name="date" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="attendance_entry_check">Hora de Entrada</label>
                                <input type="datetime-local" class="form-control" id="attendance_entry_check" name="entry_check">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="attendance_departure_check">Hora de Salida</label>
                                <input type="datetime-local" class="form-control" id="attendance_departure_check" name="departure_check">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="attendance_lunch_entry_check">Almuerzo - Entrada</label>
                                <input type="datetime-local" class="form-control" id="attendance_lunch_entry_check" name="lunch_entry_check">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="attendance_lunch_departure_check">Almuerzo - Salida</label>
                                <input type="datetime-local" class="form-control" id="attendance_lunch_departure_check" name="lunch_departure_check">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="attendance_observations">Observaciones</label>
                        <textarea class="form-control" id="attendance_observations" name="observations" rows="3"></textarea>
                        <div class="invalid-feedback"></div>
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

<!-- Modal para marcar entrada/salida rápida -->
<div class="modal fade" id="quickModal" tabindex="-1" role="dialog" aria-labelledby="quickModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quickModalLabel">Marcar Entrada</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="quickForm" method="post">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="quick_worker_id">Trabajador <span class="text-danger">*</span></label>
                        <select class="form-control" id="quick_worker_id" name="worker_id" required>
                            <option value="">-- Seleccionar --</option>
                            @foreach($workers as $worker)
                                <option value="{{ $worker->id }}">{{ $worker->name }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>
                    <p class="text-muted">
                        <i class="fas fa-info-circle"></i> 
                        Se registrará automáticamente la fecha y hora actual.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Confirmar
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
    const csrfToken = $('meta[name="csrf-token"]').attr('content') || $('#attendanceForm input[name="_token"]').val();
    if (csrfToken) {
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': csrfToken } });
    }

    // Inicializar
    loadAttendances();
    setDefaultDates();

    // Funciones globales
    window.createAttendance = createAttendance;
    window.editAttendance = editAttendance;
    window.deleteAttendance = deleteAttendance;
    window.quickEntry = quickEntry;
    window.quickDeparture = quickDeparture;
    window.applyFilters = applyFilters;
    window.clearFilters = clearFilters;

    // Envío del formulario de asistencia
    $('#attendanceForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const id = $('#attendance_id').val();
        const url = id ? `/human-resources/attendances/${id}` : '/human-resources/attendances';
        
        if (id) formData.append('_method', 'PUT');
        
        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    $('#attendanceModal').modal('hide');
                    showSuccess(response.message);
                    loadAttendances();
                    resetAttendanceForm();
                } else {
                    showError(response.message || 'Error al procesar la solicitud');
                }
            },
            error: function(xhr) {
                handleFormErrors(xhr, '#attendanceForm');
            }
        });
    });

    // Envío del formulario rápido
    $('#quickForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const action = $('#quickModalLabel').text().includes('Entrada') ? 'quick-entry' : 'quick-departure';
        
        $.ajax({
            url: `/human-resources/attendances/${action}`,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    $('#quickModal').modal('hide');
                    showSuccess(response.message);
                    loadAttendances();
                    resetQuickForm();
                } else {
                    showError(response.message || 'Error al procesar la solicitud');
                }
            },
            error: function(xhr) {
                handleFormErrors(xhr, '#quickForm');
            }
        });
    });

    function loadAttendances() {
        const params = {
            worker_id: $('#filter_worker').val(),
            from_date: $('#filter_from_date').val(),
            to_date: $('#filter_to_date').val(),
            status: $('#filter_status').val()
        };

        $.ajax({
            url: '/human-resources/attendances/data',
            method: 'GET',
            data: params,
            success: function(response) {
                if (response.success) {
                    const tbody = $('#attendancesTable tbody');
                    tbody.empty();
                    
                    response.data.forEach(function(attendance) {
                        const statusBadge = `<span class="badge ${attendance.status_badge_class}">${attendance.status}</span>`;
                        
                        const row = `
                            <tr>
                                <td>${attendance.worker_name}</td>
                                <td>${attendance.date}</td>
                                <td>${attendance.entry_check}</td>
                                <td>${attendance.departure_check}</td>
                                <td>${attendance.lunch_entry_check}</td>
                                <td>${attendance.lunch_departure_check}</td>
                                <td>${statusBadge}</td>
                                <td>${attendance.observations || '-'}</td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="editAttendance(${attendance.id})" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick='deleteAttendance(${attendance.id}, ${JSON.stringify(attendance.worker_name)})' title="Eliminar">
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
                showError('Error al cargar las asistencias');
            }
        });
    }

    function createAttendance() {
        resetAttendanceForm();
        $('#attendanceModalLabel').text('Registrar Asistencia');
        $('#attendanceModal').modal('show');
    }

    function editAttendance(id) {
        $.ajax({
            url: `/human-resources/attendances/${id}`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    const attendance = response.data;
                    $('#attendance_id').val(attendance.id);
                    $('#attendance_worker_id').val(attendance.worker_id);
                    $('#attendance_date').val(attendance.date);
                    $('#attendance_entry_check').val(formatDateTimeLocal(attendance.entry_check));
                    $('#attendance_departure_check').val(formatDateTimeLocal(attendance.departure_check));
                    $('#attendance_lunch_entry_check').val(formatDateTimeLocal(attendance.lunch_entry_check));
                    $('#attendance_lunch_departure_check').val(formatDateTimeLocal(attendance.lunch_departure_check));
                    $('#attendance_observations').val(attendance.observations);
                    $('#attendanceModalLabel').text('Editar Asistencia');
                    $('#attendanceModal').modal('show');
                }
            },
            error: function(xhr) {
                showError('Error al cargar los datos de la asistencia');
            }
        });
    }

    function deleteAttendance(id, workerName) {
        if (confirm(`¿Estás seguro de eliminar el registro de asistencia de "${workerName}"?`)) {
            $.ajax({
                url: `/human-resources/attendances/${id}`,
                method: 'POST',
                data: { _method: 'DELETE', _token: csrfToken },
                success: function(response) {
                    if (response.success) {
                        showSuccess(response.message);
                        loadAttendances();
                    }
                },
                error: function(xhr) {
                    showError((xhr.responseJSON || {}).message || 'Error al eliminar la asistencia');
                }
            });
        }
    }

    function quickEntry() {
        resetQuickForm();
        $('#quickModalLabel').text('Marcar Entrada');
        $('#quickModal').modal('show');
    }

    function quickDeparture() {
        resetQuickForm();
        $('#quickModalLabel').text('Marcar Salida');
        $('#quickModal').modal('show');
    }

    function applyFilters() {
        loadAttendances();
    }

    function clearFilters() {
        $('#filter_worker').val('');
        $('#filter_from_date').val('');
        $('#filter_to_date').val('');
        $('#filter_status').val('');
        loadAttendances();
    }

    function setDefaultDates() {
        const today = new Date().toISOString().split('T')[0];
        $('#attendance_date').val(today);
        $('#filter_from_date').val(today);
        $('#filter_to_date').val(today);
    }

    function formatDateTimeLocal(datetime) {
        if (!datetime) return '';
        return new Date(datetime).toISOString().slice(0, 16);
    }

    function resetAttendanceForm() {
        $('#attendanceForm')[0].reset();
        $('#attendance_id').val('');
        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').text('');
        setDefaultDates();
    }

    function resetQuickForm() {
        $('#quickForm')[0].reset();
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
        alert('Éxito: ' + message);
    }

    function showError(message) {
        alert('Error: ' + message);
    }
});
</script>
@endpush
