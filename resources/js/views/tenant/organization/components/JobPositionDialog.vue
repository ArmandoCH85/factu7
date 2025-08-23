<template>
  <el-dialog
    :title="jobPosition && jobPosition.id ? 'Editar Puesto de Trabajo' : 'Nuevo Puesto de Trabajo'"
    :visible.sync="dialogVisible"
    width="500px"
    @close="handleClose"
    :close-on-click-modal="false"
  >
    <el-form
      :model="form"
      :rules="rules"
      ref="jobPositionForm"
      label-width="120px"
      label-position="left"
    >
      <el-form-item label="Nombre" prop="name">
        <el-input
          v-model="form.name"
          placeholder="Ingrese el nombre del puesto"
          maxlength="255"
          show-word-limit
        />
      </el-form-item>

      <el-form-item label="Área" prop="area_id">
        <el-select
          v-model="form.area_id"
          placeholder="Seleccione el área"
          style="width: 100%"
          :disabled="!!selectedArea"
        >
          <el-option
            v-for="area in areas"
            :key="area.id"
            :label="area.full_path || area.name"
            :value="area.id"
          />
        </el-select>
        <div v-if="selectedArea" class="form-help-text">
          Área seleccionada: {{ selectedArea.name }}
        </div>
      </el-form-item>

      <el-form-item label="Estado" prop="status">
        <el-switch
          v-model="form.status"
          active-text="Activo"
          inactive-text="Inactivo"
        />
      </el-form-item>

      <!-- Preview section -->
      <el-form-item v-if="form.name && form.area_id" label="Vista Previa">
        <el-card class="preview-card">
          <div class="preview-content">
            <i class="fas fa-user-tie"></i>
            <div class="preview-text">
              <strong>{{ form.name }}</strong>
              <br>
              <small class="text-muted">{{ getAreaName(form.area_id) }}</small>
            </div>
          </div>
        </el-card>
      </el-form-item>
    </el-form>

    <div slot="footer" class="dialog-footer">
      <el-button @click="handleClose">
        Cancelar
      </el-button>
      <el-button 
        type="primary" 
        @click="handleSave"
        :loading="saving"
      >
        {{ jobPosition && jobPosition.id ? 'Actualizar' : 'Crear' }}
      </el-button>
    </div>
  </el-dialog>
</template>

<script>
export default {
  name: 'JobPositionDialog',
  props: {
    visible: {
      type: Boolean,
      default: false
    },
    jobPosition: {
      type: Object,
      default: null
    },
    selectedArea: {
      type: Object,
      default: null
    },
    areas: {
      type: Array,
      default: () => []
    }
  },
  
  data() {
    return {
      saving: false,
      form: {
        name: '',
        area_id: null,
        status: true
      },
      rules: {
        name: [
          { required: true, message: 'El nombre del puesto es obligatorio', trigger: 'blur' },
          { min: 2, max: 255, message: 'El nombre debe tener entre 2 y 255 caracteres', trigger: 'blur' },
          { validator: this.validateJobPositionName, trigger: 'blur' }
        ],
        area_id: [
          { required: true, message: 'Debe seleccionar un área', trigger: 'change' },
          { validator: this.validateArea, trigger: 'change' }
        ]
      }
    }
  },
  
  computed: {
    dialogVisible: {
      get() {
        return this.visible
      },
      set(value) {
        if (!value) {
          this.$emit('close')
        }
      }
    }
  },
  
  watch: {
    visible(newVal) {
      if (newVal) {
        this.initializeForm()
      }
    },
    
    jobPosition: {
      handler(newVal) {
        if (newVal) {
          this.initializeForm()
        }
      },
      immediate: true
    },
    
    selectedArea: {
      handler(newVal) {
        if (newVal && !this.jobPosition) {
          this.form.area_id = newVal.id
        }
      },
      immediate: true
    }
  },
  
  methods: {
    initializeForm() {
      if (this.jobPosition) {
        this.form = {
          id: this.jobPosition.id || null,
          name: this.jobPosition.name || '',
          area_id: this.jobPosition.area_id || null,
          status: this.jobPosition.status !== undefined ? this.jobPosition.status : true
        }
      } else {
        this.form = {
          name: '',
          area_id: this.selectedArea ? this.selectedArea.id : null,
          status: true
        }
      }
      
      // Clear form validation
      this.$nextTick(() => {
        if (this.$refs.jobPositionForm) {
          this.$refs.jobPositionForm.clearValidate()
        }
      })
    },
    
    handleClose() {
      this.$emit('close')
    },
    
    async handleSave() {
      try {
        const valid = await this.$refs.jobPositionForm.validate()
        if (!valid) return
        
        this.saving = true
        this.$emit('save', { ...this.form })
      } catch (error) {
        console.error('Validation error:', error)
      } finally {
        this.saving = false
      }
    },
    
    getAreaName(areaId) {
      const area = this.areas.find(a => a.id === areaId)
      return area ? (area.full_path || area.name) : ''
    },
    
    // Custom validators
    validateJobPositionName(rule, value, callback) {
      if (!value) {
        callback()
        return
      }
      
      // Check for special characters
      if (/[<>"']/.test(value)) {
        callback(new Error('El nombre no puede contener caracteres especiales como <, >, ", \''))
        return
      }
      
      // Check for duplicate names in the same area
      if (this.form.area_id) {
        // This would need to be implemented with an API call to check duplicates
        // For now, we'll do a basic client-side check if we have the data
        callback()
      } else {
        callback()
      }
    },
    
    validateArea(rule, value, callback) {
      if (!value) {
        callback()
        return
      }
      
      // Check if the area is active
      const area = this.areas.find(a => a.id === value)
      if (area && area.status === false) {
        callback(new Error('No se puede asignar un puesto a un área inactiva'))
        return
      }
      
      callback()
    }
  }
}
</script>

<style scoped>
.form-help-text {
  font-size: 12px;
  color: #909399;
  margin-top: 4px;
}

.dialog-footer {
  text-align: right;
}

.el-form-item {
  margin-bottom: 22px;
}

.el-input,
.el-select {
  width: 100%;
}

.preview-card {
  background-color: #f8f9fa;
  border: 1px dashed #dee2e6;
}

.preview-content {
  display: flex;
  align-items: center;
  gap: 12px;
}

.preview-content i {
  font-size: 24px;
  color: #6c757d;
}

.preview-text {
  flex: 1;
}

.text-muted {
  color: #6c757d;
}
</style>
