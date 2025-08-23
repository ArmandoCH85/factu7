<template>
  <el-dialog
    :title="role && role.id ? 'Editar Rol' : 'Nuevo Rol'"
    :visible.sync="dialogVisible"
    width="700px"
    @close="handleClose"
    :close-on-click-modal="false"
  >
    <el-form
      :model="form"
      :rules="rules"
      ref="roleForm"
      label-width="120px"
      label-position="left"
    >
      <el-form-item label="Nombre" prop="name">
        <el-input
          v-model="form.name"
          placeholder="Ingrese el nombre del rol"
          maxlength="255"
          show-word-limit
        />
      </el-form-item>

      <el-form-item label="Descripción" prop="description">
        <el-input
          type="textarea"
          v-model="form.description"
          placeholder="Ingrese una descripción del rol"
          :rows="3"
          maxlength="1000"
          show-word-limit
        />
      </el-form-item>

      <el-form-item label="Permisos" prop="permissions">
        <div class="permissions-container">
          <div class="permissions-header">
            <el-button 
              size="small" 
              @click="selectAllPermissions"
              :disabled="allPermissionsSelected"
            >
              Seleccionar Todos
            </el-button>
            <el-button 
              size="small" 
              @click="clearAllPermissions"
              :disabled="!hasSelectedPermissions"
            >
              Limpiar Todos
            </el-button>
            <span class="permissions-count">
              {{ form.permissions.length }} permisos seleccionados
            </span>
          </div>

          <div class="permissions-grid">
            <div 
              v-for="module in availablePermissions" 
              :key="module.module"
              class="permission-module"
            >
              <div class="module-header">
                <el-checkbox
                  :indeterminate="isModuleIndeterminate(module)"
                  v-model="moduleCheckAll[module.module]"
                  @change="handleModuleCheckAllChange(module, $event)"
                >
                  <strong>{{ formatModuleName(module.module) }}</strong>
                </el-checkbox>
              </div>
              
              <el-checkbox-group 
                v-model="form.permissions"
                class="permission-list"
              >
                <el-checkbox
                  v-for="permission in module.permissions"
                  :key="permission.slug"
                  :label="permission.slug"
                  class="permission-item"
                >
                  {{ permission.description }}
                </el-checkbox>
              </el-checkbox-group>
            </div>
          </div>
        </div>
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
        {{ role && role.id ? 'Actualizar' : 'Crear' }}
      </el-button>
    </div>
  </el-dialog>
</template>

<script>
export default {
  name: 'RoleDialog',
  props: {
    visible: {
      type: Boolean,
      default: false
    },
    role: {
      type: Object,
      default: null
    },
    availablePermissions: {
      type: Array,
      default: () => []
    }
  },
  
  data() {
    return {
      saving: false,
      form: {
        name: '',
        description: '',
        permissions: []
      },
      moduleCheckAll: {},
      rules: {
        name: [
          { required: true, message: 'El nombre del rol es obligatorio', trigger: 'blur' },
          { min: 2, max: 255, message: 'El nombre debe tener entre 2 y 255 caracteres', trigger: 'blur' },
          { validator: this.validateRoleName, trigger: 'blur' }
        ],
        description: [
          { max: 1000, message: 'La descripción no puede exceder los 1000 caracteres', trigger: 'blur' }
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
    
    allPermissionsSelected() {
      const totalPermissions = this.availablePermissions.reduce((total, module) => 
        total + module.permissions.length, 0
      )
      return this.form.permissions.length === totalPermissions
    },
    
    hasSelectedPermissions() {
      return this.form.permissions.length > 0
    }
  },
  
  watch: {
    visible(newVal) {
      if (newVal) {
        this.initializeForm()
        this.initializeModuleCheckAll()
      }
    },
    
    role: {
      handler(newVal) {
        if (newVal) {
          this.initializeForm()
        }
      },
      immediate: true
    },
    
    'form.permissions': {
      handler() {
        this.updateModuleCheckAll()
      },
      deep: true
    }
  },
  
  methods: {
    initializeForm() {
      if (this.role) {
        this.form = {
          id: this.role.id || null,
          name: this.role.name || '',
          description: this.role.description || '',
          permissions: this.role.permissions ? [...this.role.permissions] : []
        }
      } else {
        this.form = {
          name: '',
          description: '',
          permissions: []
        }
      }
      
      // Clear form validation
      this.$nextTick(() => {
        if (this.$refs.roleForm) {
          this.$refs.roleForm.clearValidate()
        }
      })
    },
    
    initializeModuleCheckAll() {
      this.moduleCheckAll = {}
      this.availablePermissions.forEach(module => {
        this.$set(this.moduleCheckAll, module.module, false)
      })
      this.updateModuleCheckAll()
    },
    
    updateModuleCheckAll() {
      this.availablePermissions.forEach(module => {
        const modulePermissions = module.permissions.map(p => p.slug)
        const selectedModulePermissions = this.form.permissions.filter(p => 
          modulePermissions.includes(p)
        )
        
        this.$set(
          this.moduleCheckAll, 
          module.module, 
          selectedModulePermissions.length === modulePermissions.length
        )
      })
    },
    
    isModuleIndeterminate(module) {
      const modulePermissions = module.permissions.map(p => p.slug)
      const selectedModulePermissions = this.form.permissions.filter(p => 
        modulePermissions.includes(p)
      )
      
      return selectedModulePermissions.length > 0 && 
             selectedModulePermissions.length < modulePermissions.length
    },
    
    handleModuleCheckAllChange(module, checked) {
      const modulePermissions = module.permissions.map(p => p.slug)
      
      if (checked) {
        // Add all module permissions
        modulePermissions.forEach(permission => {
          if (!this.form.permissions.includes(permission)) {
            this.form.permissions.push(permission)
          }
        })
      } else {
        // Remove all module permissions
        this.form.permissions = this.form.permissions.filter(permission => 
          !modulePermissions.includes(permission)
        )
      }
    },
    
    selectAllPermissions() {
      this.form.permissions = []
      this.availablePermissions.forEach(module => {
        module.permissions.forEach(permission => {
          this.form.permissions.push(permission.slug)
        })
      })
    },
    
    clearAllPermissions() {
      this.form.permissions = []
    },
    
    formatModuleName(moduleName) {
      const moduleNames = {
        'documents': 'Documentos',
        'items': 'Productos',
        'customers': 'Clientes',
        'users': 'Usuarios',
        'reports': 'Reportes',
        'inventory': 'Inventario',
        'purchases': 'Compras',
        'settings': 'Configuración',
        'sales': 'Ventas',
        'finance': 'Finanzas'
      }
      return moduleNames[moduleName] || moduleName.charAt(0).toUpperCase() + moduleName.slice(1)
    },
    
    handleClose() {
      this.$emit('close')
    },
    
    async handleSave() {
      try {
        const valid = await this.$refs.roleForm.validate()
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
    validateRoleName(rule, value, callback) {
      if (!value) {
        callback()
        return
      }
      
      // Check for special characters
      if (/[<>"']/.test(value)) {
        callback(new Error('El nombre no puede contener caracteres especiales como <, >, ", \''))
        return
      }
      
      // Check for reserved names
      const reservedNames = ['system', 'root', 'admin', 'administrator']
      if (reservedNames.includes(value.toLowerCase())) {
        callback(new Error('El nombre del rol no puede usar nombres reservados del sistema'))
        return
      }
      
      callback()
    }
  }
}
</script>

<style scoped>
.permissions-container {
  border: 1px solid #dcdfe6;
  border-radius: 4px;
  padding: 16px;
  background-color: #fafafa;
}

.permissions-header {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 16px;
  padding-bottom: 12px;
  border-bottom: 1px solid #e4e7ed;
}

.permissions-count {
  margin-left: auto;
  font-size: 12px;
  color: #909399;
}

.permissions-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 16px;
}

.permission-module {
  border: 1px solid #e4e7ed;
  border-radius: 4px;
  padding: 12px;
  background-color: white;
}

.module-header {
  margin-bottom: 12px;
  padding-bottom: 8px;
  border-bottom: 1px solid #f0f0f0;
}

.permission-list {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.permission-item {
  margin: 0;
  padding: 4px 0;
}

.dialog-footer {
  text-align: right;
}

.el-form-item {
  margin-bottom: 22px;
}

.el-checkbox {
  white-space: normal;
  line-height: 1.4;
}

.el-checkbox__label {
  font-size: 13px;
}
</style>
