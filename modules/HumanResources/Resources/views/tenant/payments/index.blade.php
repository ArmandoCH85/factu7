@extends('tenant.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-money-bill-wave"></i> Gestión de Pagos
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-primary" onclick="createPayment()">
                            <i class="fas fa-plus"></i> Nuevo Pago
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
                            <label for="filter_month">Mes:</label>
                            <select class="form-control" id="filter_month">
                                <option value="">-- Todos --</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="filter_year">Año:</label>
                            <select class="form-control" id="filter_year">
                                <option value="">-- Todos --</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="filter_from_date">Desde:</label>
                            <input type="date" class="form-control" id="filter_from_date">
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
                                <button type="button" class="btn btn-success" onclick="showSummary()">
                                    <i class="fas fa-chart-bar"></i> Resumen
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="paymentsTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Trabajador</th>
                                    <th>Fecha Pago</th>
                                    <th>Período</th>
                                    <th>Monto</th>
                                    <th>Método Pago</th>
                                    <th>Referencia</th>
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

<!-- Modal para crear/editar pago -->
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentModalLabel">Nuevo Pago</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="paymentForm" method="post">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="modal-body">
                    <input type="hidden" id="payment_id" name="id">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="payment_worker_id">Trabajador <span class="text-danger">*</span></label>
                                <select class="form-control" id="payment_worker_id" name="worker_id" required>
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
                                <label for="payment_date">Fecha de Pago <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="payment_date" name="payment_date" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="payment_month">Mes del Pago <span class="text-danger">*</span></label>
                                <select class="form-control" id="payment_month" name="payment_month" required>
                                    <option value="">-- Seleccionar --</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="payment_year">Año del Pago <span class="text-danger">*</span></label>
                                <select class="form-control" id="payment_year" name="payment_year" required>
                                    <option value="">-- Seleccionar --</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="payment_amount">Monto <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">S/</span>
                                    </div>
                                    <input type="number" class="form-control" id="payment_amount" name="amount" step="0.01" min="0" required>
                                </div>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="payment_method_type_id">Método de Pago <span class="text-danger">*</span></label>
                                <select class="form-control" id="payment_method_type_id" name="payment_method_type_id" required>
                                    <option value="">-- Seleccionar --</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="payment_reference">Referencia</label>
                        <input type="text" class="form-control" id="payment_reference" name="reference" placeholder="Número de operación, cheque, etc.">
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

<!-- Modal para resumen de pagos -->
<div class="modal fade" id="summaryModal" tabindex="-1" role="dialog" aria-labelledby="summaryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="summaryModalLabel">Resumen de Pagos</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="summary_worker">Trabajador:</label>
                        <select class="form-control" id="summary_worker" required>
                            <option value="">-- Seleccionar --</option>
                            @foreach($workers as $worker)
                                <option value="{{ $worker->id }}">{{ $worker->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="summary_year">Año:</label>
                        <select class="form-control" id="summary_year">
                            <option value="">-- Seleccionar --</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>&nbsp;</label>
                        <div>
                            <button type="button" class="btn btn-info" onclick="loadSummary()">
                                <i class="fas fa-search"></i> Consultar
                            </button>
                        </div>
                    </div>
                </div>
                <div id="summaryContent">
                    <p class="text-muted text-center">Selecciona un trabajador y año para ver el resumen</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // CSRF global
    const csrfToken = $('meta[name="csrf-token"]').attr('content') || $('#paymentForm input[name="_token"]').val();
    if (csrfToken) {
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': csrfToken } });
    }

    // Inicializar
    loadPayments();
    loadMonths();
    loadYears();
    loadPaymentMethods();
    setDefaultDates();

    // Funciones globales
    window.createPayment = createPayment;
    window.editPayment = editPayment;
    window.deletePayment = deletePayment;
    window.showSummary = showSummary;
    window.loadSummary = loadSummary;
    window.applyFilters = applyFilters;
    window.clearFilters = clearFilters;

    // Envío del formulario
    $('#paymentForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const id = $('#payment_id').val();
        const url = id ? `/human-resources/payments/${id}` : '/human-resources/payments';
        
        if (id) formData.append('_method', 'PUT');
        
        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    $('#paymentModal').modal('hide');
                    showSuccess(response.message);
                    loadPayments();
                    resetPaymentForm();
                } else {
                    showError(response.message || 'Error al procesar la solicitud');
                }
            },
            error: function(xhr) {
                handleFormErrors(xhr, '#paymentForm');
            }
        });
    });

    function loadPayments() {
        const params = {
            worker_id: $('#filter_worker').val(),
            payment_month: $('#filter_month').val(),
            payment_year: $('#filter_year').val(),
            from_date: $('#filter_from_date').val(),
            to_date: $('#filter_to_date').val()
        };

        $.ajax({
            url: '/human-resources/payments/data',
            method: 'GET',
            data: params,
            success: function(response) {
                if (response.success) {
                    const tbody = $('#paymentsTable tbody');
                    tbody.empty();
                    
                    response.data.forEach(function(payment) {
                        const row = `
                            <tr>
                                <td>${payment.worker_name}</td>
                                <td>${payment.payment_date}</td>
                                <td>${payment.period}</td>
                                <td class="text-right">${payment.amount}</td>
                                <td>${payment.payment_method}</td>
                                <td>${payment.reference}</td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="editPayment(${payment.id})" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick='deletePayment(${payment.id}, ${JSON.stringify(payment.worker_name)})' title="Eliminar">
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
                showError('Error al cargar los pagos');
            }
        });
    }

    function createPayment() {
        resetPaymentForm();
        $('#paymentModalLabel').text('Nuevo Pago');
        $('#paymentModal').modal('show');
    }

    function editPayment(id) {
        $.ajax({
            url: `/human-resources/payments/${id}`,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    const payment = response.data;
                    $('#payment_id').val(payment.id);
                    $('#payment_worker_id').val(payment.worker_id);
                    $('#payment_date').val(payment.payment_date);
                    $('#payment_month').val(payment.payment_month);
                    $('#payment_year').val(payment.payment_year);
                    $('#payment_amount').val(payment.amount);
                    $('#payment_method_type_id').val(payment.payment_method_type_id);
                    $('#payment_reference').val(payment.reference);
                    $('#paymentModalLabel').text('Editar Pago');
                    $('#paymentModal').modal('show');
                }
            },
            error: function(xhr) {
                showError('Error al cargar los datos del pago');
            }
        });
    }

    function deletePayment(id, workerName) {
        if (confirm(`¿Estás seguro de eliminar el pago de "${workerName}"?`)) {
            $.ajax({
                url: `/human-resources/payments/${id}`,
                method: 'POST',
                data: { _method: 'DELETE', _token: csrfToken },
                success: function(response) {
                    if (response.success) {
                        showSuccess(response.message);
                        loadPayments();
                    }
                },
                error: function(xhr) {
                    showError((xhr.responseJSON || {}).message || 'Error al eliminar el pago');
                }
            });
        }
    }

    function showSummary() {
        $('#summaryContent').html('<p class="text-muted text-center">Selecciona un trabajador y año para ver el resumen</p>');
        $('#summaryModal').modal('show');
    }

    function loadSummary() {
        const workerId = $('#summary_worker').val();
        const year = $('#summary_year').val();

        if (!workerId) {
            showError('Selecciona un trabajador');
            return;
        }

        $.ajax({
            url: '/human-resources/payments/summary',
            method: 'GET',
            data: { worker_id: workerId, year: year },
            success: function(response) {
                if (response.success) {
                    const data = response.data;
                    let html = `
                        <div class="card">
                            <div class="card-header">
                                <h5>Resumen de ${data.worker.name} - ${data.year}</h5>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <div class="info-box">
                                            <span class="info-box-icon bg-info"><i class="fas fa-money-bill-wave"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">Total Pagado</span>
                                                <span class="info-box-number">S/ ${data.total_amount.toFixed(2)}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="info-box">
                                            <span class="info-box-icon bg-success"><i class="fas fa-calendar-check"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">Total Pagos</span>
                                                <span class="info-box-number">${data.payments_count}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="info-box">
                                            <span class="info-box-icon bg-warning"><i class="fas fa-calculator"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">Promedio Mensual</span>
                                                <span class="info-box-number">S/ ${(data.total_amount / Math.max(Object.keys(data.monthly_payments).length, 1)).toFixed(2)}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <h6>Detalle por Mes:</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-striped">
                                        <thead>
                                            <tr>
                                                <th>Mes</th>
                                                <th>Cantidad Pagos</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                    `;

                    Object.keys(data.monthly_payments).forEach(function(month) {
                        const monthData = data.monthly_payments[month];
                        html += `
                            <tr>
                                <td>${monthData.month_name}</td>
                                <td>${monthData.payments_count}</td>
                                <td class="text-right">S/ ${monthData.total_amount.toFixed(2)}</td>
                            </tr>
                        `;
                    });

                    html += `
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    `;

                    $('#summaryContent').html(html);
                }
            },
            error: function(xhr) {
                showError('Error al cargar el resumen');
            }
        });
    }

    function loadMonths() {
        $.ajax({
            url: '/human-resources/payments/months',
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    const selects = ['#filter_month', '#payment_month'];
                    selects.forEach(function(selector) {
                        const select = $(selector);
                        const currentValue = select.val();
                        select.empty();
                        if (selector === '#filter_month') {
                            select.append('<option value="">-- Todos --</option>');
                        } else {
                            select.append('<option value="">-- Seleccionar --</option>');
                        }
                        Object.keys(response.data).forEach(function(key) {
                            select.append(`<option value="${key}">${response.data[key]}</option>`);
                        });
                        select.val(currentValue);
                    });
                }
            }
        });
    }

    function loadYears() {
        $.ajax({
            url: '/human-resources/payments/years',
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    const selects = ['#filter_year', '#payment_year', '#summary_year'];
                    selects.forEach(function(selector) {
                        const select = $(selector);
                        const currentValue = select.val();
                        select.empty();
                        if (selector === '#filter_year' || selector === '#summary_year') {
                            select.append('<option value="">-- Todos --</option>');
                        } else {
                            select.append('<option value="">-- Seleccionar --</option>');
                        }
                        response.data.forEach(function(year) {
                            select.append(`<option value="${year}">${year}</option>`);
                        });
                        select.val(currentValue);
                    });
                }
            }
        });
    }

    function loadPaymentMethods() {
        // Por ahora, opciones básicas - se puede mejorar con endpoint
        const select = $('#payment_method_type_id');
        select.empty().append('<option value="">-- Seleccionar --</option>');
        select.append('<option value="1">Efectivo</option>');
        select.append('<option value="2">Transferencia Bancaria</option>');
        select.append('<option value="3">Cheque</option>');
    }

    function applyFilters() {
        loadPayments();
    }

    function clearFilters() {
        $('#filter_worker').val('');
        $('#filter_month').val('');
        $('#filter_year').val('');
        $('#filter_from_date').val('');
        $('#filter_to_date').val('');
        loadPayments();
    }

    function setDefaultDates() {
        const today = new Date().toISOString().split('T')[0];
        const currentMonth = String(new Date().getMonth() + 1).padStart(2, '0');
        const currentYear = String(new Date().getFullYear());
        
        $('#payment_date').val(today);
        $('#payment_month').val(currentMonth);
        $('#payment_year').val(currentYear);
    }

    function resetPaymentForm() {
        $('#paymentForm')[0].reset();
        $('#payment_id').val('');
        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').text('');
        setDefaultDates();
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
