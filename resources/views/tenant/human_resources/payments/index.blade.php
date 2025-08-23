@extends('tenant.layouts.app')

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="card card-info">
            <div class="card-header">
                <h3><i class="fas fa-money-bill-wave"></i> Gestión de Pagos</h3>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <button type="button" class="btn btn-primary" onclick="showCreatePaymentModal()">
                            <i class="fas fa-plus"></i> Nuevo Pago
                        </button>
                    </div>
                    <div class="col-md-3">
                        <select class="form-control" id="filterWorker">
                            <option value="">Todos los trabajadores</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-control" id="filterMonth">
                            <option value="">Todos los meses</option>
                            <option value="01">Enero</option>
                            <option value="02">Febrero</option>
                            <option value="03">Marzo</option>
                            <option value="04">Abril</option>
                            <option value="05">Mayo</option>
                            <option value="06">Junio</option>
                            <option value="07">Julio</option>
                            <option value="08">Agosto</option>
                            <option value="09">Septiembre</option>
                            <option value="10">Octubre</option>
                            <option value="11">Noviembre</option>
                            <option value="12">Diciembre</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-control" id="filterYear">
                            <option value="">Todos los años</option>
                            <option value="2025">2025</option>
                            <option value="2024">2024</option>
                            <option value="2023">2023</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="card bg-light">
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-3">
                                        <h5 class="text-primary">Total Pagado</h5>
                                        <h4 id="totalPaid">S/ 0.00</h4>
                                    </div>
                                    <div class="col-md-3">
                                        <h5 class="text-success">Este Mes</h5>
                                        <h4 id="thisMonth">S/ 0.00</h4>
                                    </div>
                                    <div class="col-md-3">
                                        <h5 class="text-info">Promedio</h5>
                                        <h4 id="average">S/ 0.00</h4>
                                    </div>
                                    <div class="col-md-3">
                                        <h5 class="text-warning">Trabajadores</h5>
                                        <h4 id="totalWorkers">0</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="paymentsTable">
                        <thead class="thead-dark">
                            <tr>
                                <th>Fecha</th>
                                <th>Trabajador</th>
                                <th>Concepto</th>
                                <th>Monto</th>
                                <th>Método de Pago</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    <i class="fas fa-info-circle"></i> 
                                    No hay pagos registrados. Haz clic en "Nuevo Pago" para agregar uno.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle"></i>
                    <strong>Gestión de Pagos</strong>
                    <br>
                    Aquí puedes registrar los pagos realizados a los trabajadores, consultar el historial y generar reportes.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para crear pago -->
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nuevo Pago</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="paymentForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Trabajador *</label>
                                <select class="form-control" name="worker_id" required>
                                    <option value="">Seleccionar trabajador...</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Fecha de Pago *</label>
                                <input type="date" class="form-control" name="payment_date" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Concepto *</label>
                                <select class="form-control" name="concept" required>
                                    <option value="">Seleccionar concepto...</option>
                                    <option value="salary">Salario</option>
                                    <option value="bonus">Bonificación</option>
                                    <option value="overtime">Horas Extra</option>
                                    <option value="commission">Comisión</option>
                                    <option value="other">Otro</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Monto *</label>
                                <input type="number" step="0.01" class="form-control" name="amount" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Método de Pago</label>
                                <select class="form-control" name="payment_method">
                                    <option value="cash">Efectivo</option>
                                    <option value="bank_transfer">Transferencia Bancaria</option>
                                    <option value="check">Cheque</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Referencia</label>
                                <input type="text" class="form-control" name="reference" placeholder="Número de operación, cheque, etc.">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Observaciones</label>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Observaciones adicionales..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="savePayment()">Guardar Pago</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function showCreatePaymentModal() {
    $('#paymentModal').modal('show');
}

function savePayment() {
    alert('Funcionalidad de pago pendiente de implementar');
}
</script>
@endsection
