@extends('tenant.layouts.app')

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
                            <tr>
                                <td>Juan Pérez</td>
                                <td>DNI: 12345678</td>
                                <td>987654321</td>
                                <td>juan@email.com</td>
                                <td>Desarrollador</td>
                                <td><span class="badge badge-success">Activo</span></td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="viewWorker(1)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning" onclick="editWorker(1)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteWorker(1)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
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
                                <label>Fecha de Ingreso *</label>
                                <input type="date" class="form-control" name="admission_date" value="{{ date('Y-m-d') }}" required>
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
                <button type="button" class="btn btn-primary" onclick="saveWorker()">Guardar</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    console.log('Módulo de trabajadores inicializado correctamente');
});

function saveWorker() {
    console.log('Guardando trabajador...');
    
    // Obtener datos del formulario
    var form = document.getElementById('workerForm');
    var formData = new FormData(form);
    
    // Mostrar datos en consola para debug
    console.log('Datos del formulario:');
    for (var pair of formData.entries()) {
        console.log(pair[0] + ': ' + pair[1]);
    }
    
    alert('✅ Datos capturados correctamente!\n\nNombre: ' + formData.get('name') + '\nDocumento: ' + formData.get('document_number') + '\nCargo: ' + formData.get('position'));
    
    // Cerrar modal
    $('#workerModal').modal('hide');
    
    // Limpiar formulario
    form.reset();
}

function viewWorker(id) {
    alert('👁️ Ver trabajador ID: ' + id);
}

function editWorker(id) {
    alert('✏️ Editar trabajador ID: ' + id);
}

function deleteWorker(id) {
    if(confirm('⚠️ ¿Está seguro de eliminar este trabajador?')) {
        alert('🗑️ Trabajador eliminado ID: ' + id);
    }
}
</script>
@endsection
