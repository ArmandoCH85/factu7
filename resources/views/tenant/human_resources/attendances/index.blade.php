@extends('tenant.layouts.app')

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="card card-success">
            <div class="card-header">
                <h3><i class="fas fa-clock"></i> Control de Asistencia</h3>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <button type="button" class="btn btn-success" onclick="showQuickEntryModal()">
                            <i class="fas fa-sign-in-alt"></i> Marcar Entrada
                        </button>
                        <button type="button" class="btn btn-warning ml-2" onclick="showQuickDepartureModal()">
                            <i class="fas fa-sign-out-alt"></i> Marcar Salida
                        </button>
                    </div>
                    <div class="col-md-4">
                        <input type="date" class="form-control" id="filterDate" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-4">
                        <select class="form-control" id="filterWorker">
                            <option value="">Todos los trabajadores</option>
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="attendancesTable">
                        <thead class="thead-dark">
                            <tr>
                                <th>Fecha</th>
                                <th>Trabajador</th>
                                <th>Entrada</th>
                                <th>Salida</th>
                                <th>Horas Trabajadas</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    <i class="fas fa-info-circle"></i> 
                                    No hay registros de asistencia para hoy.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle"></i>
                    <strong>Control de Asistencia</strong>
                    <br>
                    Aquí puedes registrar las entradas y salidas de los trabajadores, así como consultar el historial de asistencia.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para marcar entrada rápida -->
<div class="modal fade" id="quickEntryModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Marcar Entrada</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="quickEntryForm">
                    <div class="form-group">
                        <label>Trabajador *</label>
                        <select class="form-control" name="worker_id" required>
                            <option value="">Seleccionar trabajador...</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Hora de Entrada</label>
                        <input type="time" class="form-control" name="entry_time" value="{{ date('H:i') }}">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" onclick="saveQuickEntry()">Marcar Entrada</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para marcar salida rápida -->
<div class="modal fade" id="quickDepartureModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">Marcar Salida</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="quickDepartureForm">
                    <div class="form-group">
                        <label>Trabajador *</label>
                        <select class="form-control" name="worker_id" required>
                            <option value="">Seleccionar trabajador...</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Hora de Salida</label>
                        <input type="time" class="form-control" name="departure_time" value="{{ date('H:i') }}">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-warning" onclick="saveQuickDeparture()">Marcar Salida</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function showQuickEntryModal() {
    $('#quickEntryModal').modal('show');
}

function showQuickDepartureModal() {
    $('#quickDepartureModal').modal('show');
}

function saveQuickEntry() {
    alert('Funcionalidad de entrada pendiente de implementar');
}

function saveQuickDeparture() {
    alert('Funcionalidad de salida pendiente de implementar');
}
</script>
@endsection
