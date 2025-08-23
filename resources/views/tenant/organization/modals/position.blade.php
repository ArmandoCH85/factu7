<!-- Modal de Puestos de Trabajo -->
<div class="modal fade" id="positionModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-briefcase"></i> <span id="positionModalTitle">Nuevo Puesto de Trabajo</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="positionForm">
                <div class="modal-body">
                    <input type="hidden" id="position_id" name="id">
                    
                    <div class="form-group">
                        <label for="position_name">Nombre <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="position_name" name="name" required>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group">
                        <label for="position_area_id">Área <span class="text-danger">*</span></label>
                        <select class="form-control" id="position_area_id" name="area_id" required>
                            <option value="">-- Seleccionar área --</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group">
                        <label for="position_description">Descripción</label>
                        <textarea class="form-control" id="position_description" name="description" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="position_active" name="active" checked>
                            <label class="custom-control-label" for="position_active">Activo</label>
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
