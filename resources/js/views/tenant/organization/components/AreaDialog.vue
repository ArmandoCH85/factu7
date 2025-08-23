<template>
  <el-dialog
    :title="area && area.id ? 'Editar Área' : 'Nueva Área'"
    :visible.sync="dialogVisible"
    width="500px"
    @close="handleClose"
    :close-on-click-modal="false"
  >
    <el-form
      :model="form"
      :rules="rules"
      ref="areaForm"
      label-width="120px"
      label-position="left"
    >
      <el-form-item label="Nombre" prop="name">
        <el-input
          v-model="form.name"
          placeholder="Ingrese el nombre del área"
          maxlength="255"
          show-word-limit
        />
      </el-form-item>

      <el-form-item label="Área Padre" prop="parent_id">
        <el-select
          v-model="form.parent_id"
          placeholder="Seleccione el área padre (opcional)"
          clearable
          style="width: 100%"
        >
          <el-option
            v-for="parentArea in availableParentAreas"
            :key="parentArea.id"
            :label="parentArea.full_path || parentArea.name"
            :value="parentArea.id"
            :disabled="parentArea.id === form.id"
          />
        </el-select>
        <div class="form-help-text">
          Deje vacío si es un área principal
        </div>
      </el-form-item>

      <el-form-item label="Estado" prop="status">
        <el-switch
          v-model="form.status"
          active-text="Activo"
          inactive-text="Inactivo"
        />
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
        {{ area && area.id ? 'Actualizar' : 'Crear' }}
      </el-button>
    </div>
  </el-dialog>
</template>

<script>
export default {
  name: 'AreaDialog',
  props: {
    visible: {
      type: Boolean,
      default: false
    },
    area: {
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
        parent_id: null,
        status: true
      },
      rules: {
        name: [
          { required: true, message: 'El nombre del área es obligatorio', trigger: 'blur' },
          { min: 2, max: 255, message: 'El nombre debe tener entre 2 y 255 caracteres', trigger: 'blur' },
          { validator: this.validateAreaName, trigger: 'blur' }
        ],
        parent_id: [
          { validator: this.validateParentArea, trigger: 'change' }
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
    },
    
    availableParentAreas() {
      if (!this.areas) return []
      
      // Filter out the current area and its children to prevent circular references
      return this.areas.filter(area => {
        if (this.form.id && area.id === this.form.id) {
          return false
        }
        
        // Check if this area is a child of the current area
        if (this.form.id && this.isChildArea(area, this.form.id)) {
          return false
        }
        
        return true
      })
    }
  },
  
  watch: {
    visible(newVal) {
      if (newVal) {
        this.initializeForm()
      }
    },
    
    area: {
      handler(newVal) {
        if (newVal) {
          this.initializeForm()
        }
      },
      immediate: true
    }
  },
  
  methods: {
    initializeForm() {
      if (this.area) {
        this.form = {
          id: this.area.id || null,
          name: this.area.name || '',
          parent_id: this.area.parent_id || null,
          status: this.area.status !== undefined ? this.area.status : true
        }
      } else {
        this.form = {
          name: '',
          parent_id: null,
          status: true
        }
      }
      
      // Clear form validation
      this.$nextTick(() => {
        if (this.$refs.areaForm) {
          this.$refs.areaForm.clearValidate()
        }
      })
    },
    
    handleClose() {
      this.$emit('close')
    },
    
    async handleSave() {
      try {
        const valid = await this.$refs.areaForm.validate()
        if (!valid) return
        
        this.saving = true
        this.$emit('save', { ...this.form })
      } catch (error) {
        console.error('Validation error:', error)
      } finally {
        this.saving = false
      }
    },
    
    // Custom validators
    validateAreaName(rule, value, callback) {
      if (!value) {
        callback()
        return
      }
      
      // Check for special characters
      if (/[<>"']/.test(value)) {
        callback(new Error('El nombre no puede contener caracteres especiales como <, >, ", \''))
        return
      }
      
      // Check for duplicate names in the same level
      const duplicateArea = this.areas.find(area => 
        area.name.toLowerCase() === value.toLowerCase() &&
        area.parent_id === this.form.parent_id &&
        area.id !== this.form.id
      )
      
      if (duplicateArea) {
        callback(new Error('Ya existe un área con este nombre en el mismo nivel'))
        return
      }
      
      callback()
    },
    
    validateParentArea(rule, value, callback) {
      if (!value) {
        callback()
        return
      }
      
      // Check for self-reference
      if (this.form.id && value === this.form.id) {
        callback(new Error('Un área no puede ser padre de sí misma'))
        return
      }
      
      // Check for circular reference
      if (this.form.id && this.isChildArea(this.areas.find(a => a.id === value), this.form.id)) {
        callback(new Error('No se puede asignar como padre a un área hija'))
        return
      }
      
      callback()
    },
    
    // Helper method to check if an area is a child of another
    isChildArea(area, parentId) {
      if (!area || !parentId) return false
      
      let currentArea = area
      while (currentArea && currentArea.parent_id) {
        if (currentArea.parent_id === parentId) {
          return true
        }
        currentArea = this.areas.find(a => a.id === currentArea.parent_id)
      }
      
      return false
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
</style>
