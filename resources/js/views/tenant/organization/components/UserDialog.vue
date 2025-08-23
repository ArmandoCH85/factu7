<template>
  <el-dialog
    :title="user && user.id ? 'Editar Usuario' : 'Nuevo Usuario'"
    :visible.sync="dialogVisible"
    width="600px"
    @close="handleClose"
    :close-on-click-modal="false"
  >
    <el-form
      :model="form"
      :rules="rules"
      ref="userForm"
      label-width="140px"
      label-position="left"
    >
      <el-row :gutter="20">
        <el-col :span="24">
          <el-form-item label="Nombre Completo" prop="name">
            <el-input
              v-model="form.name"
              placeholder="Ingrese el nombre completo"
              maxlength="255"
            />
          </el-form-item>
        </el-col>
      </el-row>

      <el-row :gutter="20">
        <el-col :span="24">
          <el-form-item label="Email" prop="email">
            <el-input
              v-model="form.email"
              placeholder="Ingrese el email"
              type="email"
              maxlength="255"
            />
          </el-form-item>
        </el-col>
      </el-row>

      <el-row :gutter="20" v-if="!user || !user.id">
        <el-col :span="12">
          <el-form-item label="Contraseña" prop="password">
            <el-input
              v-model="form.password"
              placeholder="Ingrese la contraseña"
              type="password"
              show-password
            />
          </el-form-item>
        </el-col>
        <el-col :span="12">
          <el-form-item label="Confirmar" prop="password_confirmation">
            <el-input
              v-model="form.password_confirmation"
              placeholder="Confirme la contraseña"
              type="password"
              show-password
            />
          </el-form-item>
        </el-col>
      </el-row>

      <el-divider content-position="left">
        <i class="fas fa-sitemap"></i>
        Información Organizacional
      </el-divider>

      <el-row :gutter="20">
        <el-col :span="12">
          <el-form-item label="Área" prop="area_id">
            <el-select
              v-model="form.area_id"
              placeholder="Seleccione el área"
              style="width: 100%"
              @change="handleAreaChange"
              clearable
            >
              <el-option
                v-for="area in areas"
                :key="area.id"
                :label="area.full_path || area.name"
                :value="area.id"
              />
            </el-select>
          </el-form-item>
        </el-col>
        <el-col :span="12">
          <el-form-item label="Puesto de Trabajo" prop="job_position_id">
            <el-select
              v-model="form.job_position_id"
              placeholder="Seleccione el puesto"
              style="width: 100%"
              :disabled="!form.area_id"
              clearable
            >
              <el-option
                v-for="position in filteredJobPositions"
                :key="position.id"
                :label="position.name"
                :value="position.id"
              />
            </el-select>
            <div v-if="!form.area_id" class="form-help-text">
              Primero seleccione un área
            </div>
          </el-form-item>
        </el-col>
      </el-row>

      <el-row :gutter="20">
        <el-col :span="12">
          <el-form-item label="Rol" prop="role_id">
            <el-select
              v-model="form.role_id"
              placeholder="Seleccione el rol"
              style="width: 100%"
              clearable
            >
              <el-option
                v-for="role in roles"
                :key="role.id"
                :label="role.name"
                :value="role.id"
              >
                <span>{{ role.name }}</span>
                <span class="role-description">{{ role.description }}</span>
              </el-option>
            </el-select>
          </el-form-item>
        </el-col>
        <el-col :span="12">
          <el-form-item label="Tipo de Usuario" prop="type">
            <el-select
              v-model="form.type"
              placeholder="Seleccione el tipo"
              style="width: 100%"
            >
              <el-option label="Administrador" value="admin" />
              <el-option label="Vendedor" value="seller" />
              <el-option label="Integrador" value="integrator" />
            </el-select>
          </el-form-item>
        </el-col>
      </el-row>

      <el-row :gutter="20">
        <el-col :span="24">
          <el-form-item label="Establecimiento" prop="establishment_id">
            <el-select
              v-model="form.establishment_id"
              placeholder="Seleccione el establecimiento"
              style="width: 100%"
            >
              <el-option
                v-for="establishment in establishments"
                :key="establishment.id"
                :label="establishment.description"
                :value="establishment.id"
              />
            </el-select>
          </el-form-item>
        </el-col>
      </el-row>

      <!-- Preview Card -->
      <el-card v-if="showPreview" class="preview-card">
        <div slot="header" class="preview-header">
          <i class="fas fa-eye"></i>
          Vista Previa del Usuario
        </div>
        <div class="preview-content">
          <div class="user-avatar">
            <i class="fas fa-user-circle"></i>
          </div>
          <div class="user-info">
            <h4>{{ form.name || 'Nombre del Usuario' }}</h4>
            <p class="user-email">{{ form.email || 'email@ejemplo.com' }}</p>
            <div class="user-details">
              <el-tag v-if="selectedAreaName" size="small" type="info">
                <i class="fas fa-building"></i>
                {{ selectedAreaName }}
              </el-tag>
              <el-tag v-if="selectedJobPositionName" size="small" type="success">
                <i class="fas fa-user-tie"></i>
                {{ selectedJobPositionName }}
              </el-tag>
              <el-tag v-if="selectedRoleName" size="small" type="warning">
                <i class="fas fa-user-shield"></i>
                {{ selectedRoleName }}
              </el-tag>
            </div>
          </div>
        </div>
      </el-card>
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
        {{ user && user.id ? 'Actualizar' : 'Crear' }}
      </el-button>
    </div>
  </el-dialog>
</template>

<script>
export default {
  name: 'UserDialog',
  props: {
    visible: {
      type: Boolean,
      default: false
    },
    user: {
      type: Object,
      default: null
    },
    areas: {
      type: Array,
      default: () => []
    },
    jobPositions: {
      type: Array,
      default: () => []
    },
    roles: {
      type: Array,
      default: () => []
    },
    establishments: {
      type: Array,
      default: () => []
    }
  },
  
  data() {
    return {
      saving: false,
      form: {
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
        establishment_id: null,
        area_id: null,
        job_position_id: null,
        role_id: null,
        type: 'seller'
      },
      rules: {
        name: [
          { required: true, message: 'El nombre es obligatorio', trigger: 'blur' },
          { min: 2, max: 255, message: 'El nombre debe tener entre 2 y 255 caracteres', trigger: 'blur' }
        ],
        email: [
          { required: true, message: 'El email es obligatorio', trigger: 'blur' },
          { type: 'email', message: 'Ingrese un email válido', trigger: 'blur' }
        ],
        password: [
          { required: true, message: 'La contraseña es obligatoria', trigger: 'blur' },
          { min: 6, message: 'La contraseña debe tener al menos 6 caracteres', trigger: 'blur' }
        ],
        password_confirmation: [
          { required: true, message: 'Debe confirmar la contraseña', trigger: 'blur' },
          { validator: this.validatePasswordConfirmation, trigger: 'blur' }
        ],
        establishment_id: [
          { required: true, message: 'Debe seleccionar un establecimiento', trigger: 'change' }
        ],
        type: [
          { required: true, message: 'Debe seleccionar un tipo de usuario', trigger: 'change' }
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
    
    filteredJobPositions() {
      if (!this.form.area_id) return []
      return this.jobPositions.filter(position => position.area_id === this.form.area_id)
    },
    
    showPreview() {
      return this.form.name || this.form.email || this.form.area_id || this.form.job_position_id || this.form.role_id
    },
    
    selectedAreaName() {
      const area = this.areas.find(a => a.id === this.form.area_id)
      return area ? area.name : null
    },
    
    selectedJobPositionName() {
      const position = this.jobPositions.find(p => p.id === this.form.job_position_id)
      return position ? position.name : null
    },
    
    selectedRoleName() {
      const role = this.roles.find(r => r.id === this.form.role_id)
      return role ? role.name : null
    }
  },
  
  watch: {
    visible(newVal) {
      if (newVal) {
        this.initializeForm()
      }
    },
    
    user: {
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
      if (this.user) {
        this.form = {
          id: this.user.id || null,
          name: this.user.name || '',
          email: this.user.email || '',
          establishment_id: this.user.establishment_id || null,
          area_id: this.user.job_position ? this.user.job_position.area_id : null,
          job_position_id: this.user.job_position_id || null,
          role_id: this.user.role_id || null,
          type: this.user.type || 'seller'
        }
        
        // Remove password validation for existing users
        this.rules.password[0].required = false
        this.rules.password_confirmation[0].required = false
      } else {
        this.form = {
          name: '',
          email: '',
          password: '',
          password_confirmation: '',
          establishment_id: null,
          area_id: null,
          job_position_id: null,
          role_id: null,
          type: 'seller'
        }
        
        // Add password validation for new users
        this.rules.password[0].required = true
        this.rules.password_confirmation[0].required = true
      }
      
      // Clear form validation
      this.$nextTick(() => {
        if (this.$refs.userForm) {
          this.$refs.userForm.clearValidate()
        }
      })
    },
    
    handleAreaChange(areaId) {
      // Clear job position when area changes
      this.form.job_position_id = null
    },
    
    handleClose() {
      this.$emit('close')
    },
    
    async handleSave() {
      try {
        const valid = await this.$refs.userForm.validate()
        if (!valid) return
        
        this.saving = true
        
        // Prepare data for submission
        const userData = { ...this.form }
        
        // Remove password fields if empty (for updates)
        if (this.user && this.user.id && !userData.password) {
          delete userData.password
          delete userData.password_confirmation
        }
        
        this.$emit('save', userData)
      } catch (error) {
        console.error('Validation error:', error)
      } finally {
        this.saving = false
      }
    },
    
    // Custom validators
    validatePasswordConfirmation(rule, value, callback) {
      if (value !== this.form.password) {
        callback(new Error('Las contraseñas no coinciden'))
      } else {
        callback()
      }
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
  margin-bottom: 18px;
}

.role-description {
  float: right;
  color: #8492a6;
  font-size: 12px;
}

.preview-card {
  margin-top: 20px;
  background-color: #f8f9fa;
}

.preview-header {
  font-weight: 600;
  color: #495057;
}

.preview-content {
  display: flex;
  align-items: center;
  gap: 16px;
}

.user-avatar i {
  font-size: 48px;
  color: #6c757d;
}

.user-info h4 {
  margin: 0 0 4px 0;
  color: #495057;
}

.user-email {
  margin: 0 0 12px 0;
  color: #6c757d;
  font-size: 14px;
}

.user-details {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}

.user-details .el-tag {
  display: flex;
  align-items: center;
  gap: 4px;
}

.el-divider {
  margin: 24px 0 16px 0;
}

.el-divider__text {
  background-color: white;
  color: #495057;
  font-weight: 600;
}
</style>
