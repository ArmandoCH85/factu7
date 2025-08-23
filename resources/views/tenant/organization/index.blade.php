@extends('tenant.layouts.app')

@section('title')
    Gestión de Organización
@endsection

@section('breadcrumb')
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="{{ route('tenant.dashboard.index') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Organización</li>
    </ol>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Nav tabs -->
        <ul class="nav nav-tabs" id="organizationTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="areas-tab" data-toggle="tab" href="#areas" role="tab">
                    <i class="fas fa-sitemap"></i> Áreas
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="positions-tab" data-toggle="tab" href="#positions" role="tab">
                    <i class="fas fa-briefcase"></i> Puestos de Trabajo
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="roles-tab" data-toggle="tab" href="#roles" role="tab">
                    <i class="fas fa-user-shield"></i> Roles
                </a>
            </li>
        </ul>

        <!-- Tab content -->
        <div class="tab-content" id="organizationTabContent">
            <!-- Áreas Tab -->
            <div class="tab-pane fade show active" id="areas" role="tabpanel">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h3 class="card-title">
                                    <i class="fas fa-sitemap"></i> Gestión de Áreas
                                </h3>
                            </div>
                            <div class="col-md-6 text-right">
                                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#areaModal">
                                    <i class="fas fa-plus"></i> Nueva Área
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="areasTable">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Área Padre</th>
                                        <th>Puestos</th>
                                        <th>Estado</th>
                                        <th class="text-right">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Se carga via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Puestos Tab -->
            <div class="tab-pane fade" id="positions" role="tabpanel">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h3 class="card-title">
                                    <i class="fas fa-briefcase"></i> Puestos de Trabajo
                                </h3>
                            </div>
                            <div class="col-md-6 text-right">
                                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#positionModal">
                                    <i class="fas fa-plus"></i> Nuevo Puesto
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="positionsTable">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Área</th>
                                        <th>Descripción</th>
                                        <th>Usuarios Asignados</th>
                                        <th>Estado</th>
                                        <th class="text-right">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Se carga via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Roles Tab -->
            <div class="tab-pane fade" id="roles" role="tabpanel">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h3 class="card-title">
                                    <i class="fas fa-user-shield"></i> Gestión de Roles
                                </h3>
                            </div>
                            <div class="col-md-6 text-right">
                                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#roleModal">
                                    <i class="fas fa-plus"></i> Nuevo Rol
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="rolesTable">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Descripción</th>
                                        <th>Permisos</th>
                                        <th>Usuarios</th>
                                        <th>Estado</th>
                                        <th class="text-right">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Se carga via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modales -->
@include('tenant.organization.modals.area')
@include('tenant.organization.modals.position')
@include('tenant.organization.modals.role')
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // CSRF global para todas las peticiones AJAX
    const csrfToken = $('meta[name="csrf-token"]').attr('content') || $('#areaForm input[name="_token"]').val();
    if (csrfToken) {
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': csrfToken } });
    }

    // Variables globales
    let currentTab = 'areas';
    let availablePermissions = [];

    // Inicializar
    loadAreas();
    loadAvailablePermissions();

    // Event listeners para tabs
    $('#organizationTabs a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        const target = $(e.target).attr('href').substring(1);
        currentTab = target;

        switch(target) {
            case 'areas':
                loadAreas();
                break;
            case 'positions':
                loadPositions();
                break;
            case 'roles':
                loadRoles();
                break;
        }
    });

    // ==========================================
    // ÁREAS
    // ==========================================

    function loadAreas() {
        $.get('/organization/areas', function(response) {
            if (response.success) {
                renderAreasTable(response.data);
                loadAreasForSelect();
            }
        }).fail(function() {
            showError('Error al cargar las áreas');
        });
    }

    function renderAreasTable(areas) {
        const tbody = $('#areasTable tbody');
        tbody.empty();

        areas.forEach(function(area) {
            const row = `
                <tr>
                    <td>
                        <strong>${area.name}</strong>
                        ${area.level > 0 ? '<small class="text-muted d-block">└ Sub-área</small>' : ''}
                    </td>
                    <td>${area.parent_name || '-'}</td>
                    <td>
                        <span class="badge badge-info">${area.job_positions_count} puestos</span>
                    </td>
                    <td>
                        <span class="badge badge-${area.active ? 'success' : 'secondary'}">
                            ${area.active ? 'Activo' : 'Inactivo'}
                        </span>
                    </td>
                    <td class="text-right">
                        <button class="btn btn-sm btn-info" onclick="editArea(${area.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick='deleteArea(${area.id}, ${JSON.stringify(area.name)})'>
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            tbody.append(row);
        });
    }

    function loadAreasForSelect() {
        $.get('/organization/areas/for-select', function(response) {
            if (response.success) {
                const select = $('#area_parent_id, #position_area_id');
                select.find('option:not(:first)').remove();

                response.data.forEach(function(area) {
                    // API devuelve { id, name, level }
                    select.append(`<option value="${area.id}">${area.name}</option>`);
                });
            }
        });
    }

    // Form de áreas
    $('#areaForm').on('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const id = $('#area_id').val();
        const url = id ? `/organization/areas/${id}` : '/organization/areas';

        // Importante: usar POST siempre y spoofear método para evitar 419/CSRF con PUT multipart
        if (id) formData.append('_method', 'PUT');

        $.ajax({
            url: url,
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': $('#areaForm input[name="_token"]').val() },
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    $('#areaModal').modal('hide');
                    showSuccess(response.message);
                    loadAreas();
                    resetAreaForm();
                } else {
                    // Si el backend devuelve success=false con 200
                    showError(response.message || 'Error al procesar la solicitud');
                }
            },
            error: function(xhr) {
                handleFormErrors(xhr, '#areaForm');
            }
        });
    });

    function editArea(id) {
        $.get(`/organization/areas/${id}`, function(response) {
            if (response.success) {
                const area = response.data;
                $('#area_id').val(area.id);
                $('#area_name').val(area.name);
                $('#area_parent_id').val(area.parent_id || '');
                $('#area_status').prop('checked', !!(area.status ?? area.active));
                $('#areaModalTitle').text('Editar Área');
                $('#areaModal').modal('show');
            }
        });
    }

    function deleteArea(id, name) {
        if (confirm(`¿Estás seguro de eliminar el área "${name}"?`)) {
            $.ajax({
                url: `/organization/areas/${id}`,
                method: 'POST',
                data: {_method: 'DELETE', _token: $('meta[name="csrf-token"]').attr('content') || $('#areaForm input[name="_token"]').val()},
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') || $('#areaForm input[name="_token"]').val() },
                success: function(response) {
                    if (response.success) {
                        showSuccess(response.message);
                        loadAreas();
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON;
                    showError(response.message || 'Error al eliminar el área');
                }
            });
        }
    }

    function resetAreaForm() {
        $('#areaForm')[0].reset();
        $('#area_id').val('');
        $('#areaModalTitle').text('Nueva Área');
        clearFormErrors('#areaForm');
    }

    // ==========================================
    // PUESTOS DE TRABAJO
    // ==========================================

    function loadPositions() {
        $.get('/organization/job-positions', function(response) {
            if (response.success) {
                renderPositionsTable(response.data);
            }
        }).fail(function() {
            showError('Error al cargar los puestos de trabajo');
        });
    }

    function renderPositionsTable(positions) {
        const tbody = $('#positionsTable tbody');
        tbody.empty();

        positions.forEach(function(position) {
            const row = `
                <tr>
                    <td><strong>${position.name}</strong></td>
                    <td>${position.area_name}</td>
                    <td>${position.description || '-'}</td>
                    <td>
                        <span class="badge badge-primary">${position.users_count} usuarios</span>
                    </td>
                    <td>
                        <span class="badge badge-${position.active ? 'success' : 'secondary'}">
                            ${position.active ? 'Activo' : 'Inactivo'}
                        </span>
                    </td>
                    <td class="text-right">
                        <button class="btn btn-sm btn-info" onclick="editPosition(${position.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick='deletePosition(${position.id}, ${JSON.stringify(position.name)})'>
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            tbody.append(row);
        });
    }

    // Form de puestos
    $('#positionForm').on('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const id = $('#position_id').val();
        const url = id ? `/organization/job-positions/${id}` : '/organization/job-positions';
        const method = id ? 'PUT' : 'POST';

        $.ajax({
            url: url,
            method: method,
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    $('#positionModal').modal('hide');
                    showSuccess(response.message);
                    loadPositions();
                    resetPositionForm();
                }
            },
            error: function(xhr) {
                handleFormErrors(xhr, '#positionForm');
            }
        });
    });

    function editPosition(id) {
        $.get(`/organization/job-positions/${id}`, function(response) {
            if (response.success) {
                const position = response.data;
                $('#position_id').val(position.id);
                $('#position_name').val(position.name);
                $('#position_area_id').val(position.area_id);
                $('#position_description').val(position.description || '');
                $('#position_active').prop('checked', position.active);
                $('#positionModalTitle').text('Editar Puesto de Trabajo');
                $('#positionModal').modal('show');
            }
        });
    }

    function deletePosition(id, name) {
        if (confirm(`¿Estás seguro de eliminar el puesto "${name}"?`)) {
            $.ajax({
                url: `/organization/job-positions/${id}`,
                method: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        showSuccess(response.message);
                        loadPositions();
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON;
                    showError(response.message || 'Error al eliminar el puesto');
                }
            });
        }
    }

    function resetPositionForm() {
        $('#positionForm')[0].reset();
        $('#position_id').val('');
        $('#positionModalTitle').text('Nuevo Puesto de Trabajo');
        clearFormErrors('#positionForm');
    }

    // ==========================================
    // ROLES
    // ==========================================

    function loadRoles() {
        $.get('/roles', function(response) {
            if (response.success) {
                renderRolesTable(response.data);
            }
        }).fail(function() {
            showError('Error al cargar los roles');
        });
    }

    function renderRolesTable(roles) {
        const tbody = $('#rolesTable tbody');
        tbody.empty();

        roles.forEach(function(role) {
            const row = `
                <tr>
                    <td><strong>${role.name}</strong></td>
                    <td>${role.description || '-'}</td>
                    <td>
                        <span class="badge badge-info">${role.permissions_count} permisos</span>
                    </td>
                    <td>
                        <span class="badge badge-primary">${role.users_count} usuarios</span>
                    </td>
                    <td>
                        <span class="badge badge-${role.active ? 'success' : 'secondary'}">
                            ${role.active ? 'Activo' : 'Inactivo'}
                        </span>
                    </td>
                    <td class="text-right">
                        <button class="btn btn-sm btn-info" onclick="editRole(${role.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick='deleteRole(${role.id}, ${JSON.stringify(role.name)})'>
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            tbody.append(row);
        });
    }

    function loadAvailablePermissions() {
        $.get('/roles/permissions/available', function(response) {
            if (response.success) {
                availablePermissions = response.data;
                renderPermissionsCheckboxes();
            }
        });
    }

    function renderPermissionsCheckboxes() {
        const container = $('#permissionsContainer');
        container.empty();

        // Agrupar permisos por módulo
        const groupedPermissions = {};
        availablePermissions.forEach(function(permission) {
            const module = permission.module || 'general';
            if (!groupedPermissions[module]) {
                groupedPermissions[module] = [];
            }
            groupedPermissions[module].push(permission);
        });

        // Renderizar por grupos
        Object.keys(groupedPermissions).forEach(function(module) {
            const moduleDiv = `
                <div class="col-md-6 mb-3">
                    <h6 class="text-primary">${module.charAt(0).toUpperCase() + module.slice(1)}</h6>
                    <div class="permissions-group">
                        ${groupedPermissions[module].map(permission => `
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input permission-checkbox"
                                       id="perm_${permission.slug}" name="permissions[]" value="${permission.slug}">
                                <label class="custom-control-label" for="perm_${permission.slug}">
                                    ${permission.name}
                                </label>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;
            container.append(moduleDiv);
        });
    }

    // Form de roles
    $('#roleForm').on('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const id = $('#role_id').val();
        const url = id ? `/roles/${id}` : '/roles';
        const method = id ? 'PUT' : 'POST';

        $.ajax({
            url: url,
            method: method,
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    $('#roleModal').modal('hide');
                    showSuccess(response.message);
                    loadRoles();
                    resetRoleForm();
                }
            },
            error: function(xhr) {
                handleFormErrors(xhr, '#roleForm');
            }
        });
    });

    function editRole(id) {
        $.get(`/roles/${id}`, function(response) {
            if (response.success) {
                const role = response.data;
                $('#role_id').val(role.id);
                $('#role_name').val(role.name);
                $('#role_description').val(role.description || '');
                $('#role_active').prop('checked', role.active);

                // Marcar permisos
                $('.permission-checkbox').prop('checked', false);
                if (role.permissions) {
                    role.permissions.forEach(function(permission) {
                        $(`#perm_${permission.permission_slug}`).prop('checked', true);
                    });
                }

                $('#roleModalTitle').text('Editar Rol');
                $('#roleModal').modal('show');
            }
        });
    }

    function deleteRole(id, name) {
        if (confirm(`¿Estás seguro de eliminar el rol "${name}"?`)) {
            $.ajax({
                url: `/roles/${id}`,
                method: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        showSuccess(response.message);
                        loadRoles();
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON;
                    showError(response.message || 'Error al eliminar el rol');
                }
            });
        }
    }

    function resetRoleForm() {
        $('#roleForm')[0].reset();
        $('#role_id').val('');
        $('#roleModalTitle').text('Nuevo Rol');
        $('.permission-checkbox').prop('checked', false);
        clearFormErrors('#roleForm');
    }

    // ==========================================
    // FUNCIONES AUXILIARES
    // ==========================================

    function showSuccess(message) {
        // Usar el sistema de notificaciones del tema
        if (typeof toastr !== 'undefined') {
            toastr.success(message);
        } else {
            alert(message);
        }
    }

    function showError(message) {
        if (typeof toastr !== 'undefined') {
            toastr.error(message);
        } else {
            alert(message);
        }
    }

    function handleFormErrors(xhr, formSelector) {
        const response = xhr.responseJSON;

        if (response.errors) {
            Object.keys(response.errors).forEach(function(field) {
                const input = $(`${formSelector} [name="${field}"]`);
                input.addClass('is-invalid');
                input.siblings('.invalid-feedback').text(response.errors[field][0]);
            });
        } else {
            showError(response.message || 'Error al procesar la solicitud');
        }
    }

    function clearFormErrors(formSelector) {
        $(`${formSelector} .is-invalid`).removeClass('is-invalid');
        $(`${formSelector} .invalid-feedback`).text('');
    }

    // Event listeners para limpiar errores al escribir
    $(document).on('input change', '.form-control', function() {
        $(this).removeClass('is-invalid');
        $(this).siblings('.invalid-feedback').text('');
    });

    // Reset forms cuando se abren los modales
    $('#areaModal').on('show.bs.modal', function() {
        if (!$('#area_id').val()) {
            resetAreaForm();
        }
    });

    $('#positionModal').on('show.bs.modal', function() {
        if (!$('#position_id').val()) {
            resetPositionForm();
        }
    });

    $('#roleModal').on('show.bs.modal', function() {
        if (!$('#role_id').val()) {
            resetRoleForm();
        }
    });

    // Exponer funciones globalmente (para los onclick en la tabla)
    window.editArea = editArea;
    window.deleteArea = deleteArea;
    window.editPosition = editPosition;
    window.deletePosition = deletePosition;
    window.editRole = editRole;
    window.deleteRole = deleteRole;
});
</script>
@endpush
