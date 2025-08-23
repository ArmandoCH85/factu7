<!-- Modal de Áreas -->
<div class="modal fade" id="areaModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-sitemap"></i> <span id="areaModalTitle">Nueva Área</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="areaForm" method="post">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="modal-body">
                    <input type="hidden" id="area_id" name="id">

                    <div class="form-group">
                        <label for="area_name">Nombre <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="area_name" name="name" required>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group">
                        <label for="area_parent_id">Área Padre</label>
                        <select class="form-control" id="area_parent_id" name="parent_id">
                            <option value="">-- Sin área padre --</option>
                        </select>
                        <small class="form-text text-muted">Selecciona un área padre para crear una sub-área</small>
                    </div>


                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="hidden" name="status" value="0">
                            <input type="checkbox" class="custom-control-input" id="area_status" name="status" value="1" checked>
                            <label class="custom-control-label" for="area_status">Activo</label>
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
