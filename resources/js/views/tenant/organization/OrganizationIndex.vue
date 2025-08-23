<template>
  <div class="organization-container">
    <!-- Header -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">
              <i class="fas fa-sitemap"></i>
              Gestión de Organización
            </h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item">
                <router-link to="/dashboard">Dashboard</router-link>
              </li>
              <li class="breadcrumb-item active">Organización</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <!-- Tabs Navigation -->
                <el-tabs v-model="activeTab" type="border-card" @tab-click="handleTabClick">
                  
                  <!-- Tab 1: Organigrama -->
                  <el-tab-pane label="Organigrama" name="organigrama">
                    <div class="row">
                      <!-- Areas Tree -->
                      <div class="col-md-6">
                        <div class="card">
                          <div class="card-header">
                            <h3 class="card-title">
                              <i class="fas fa-sitemap"></i>
                              Estructura Organizacional
                            </h3>
                            <div class="card-tools">
                              <el-button 
                                type="primary" 
                                size="small" 
                                icon="el-icon-plus"
                                @click="showAreaDialog()"
                              >
                                Nueva Área
                              </el-button>
                            </div>
                          </div>
                          <div class="card-body">
                            <el-tree
                              :data="areasTree"
                              :props="treeProps"
                              node-key="id"
                              :expand-on-click-node="false"
                              :render-content="renderTreeNode"
                              @node-click="handleAreaClick"
                              ref="areasTree"
                            >
                            </el-tree>
                          </div>
                        </div>
                      </div>

                      <!-- Job Positions Table -->
                      <div class="col-md-6">
                        <div class="card">
                          <div class="card-header">
                            <h3 class="card-title">
                              <i class="fas fa-users"></i>
                              Puestos de Trabajo
                              <span v-if="selectedArea" class="text-muted">
                                - {{ selectedArea.name }}
                              </span>
                            </h3>
                            <div class="card-tools">
                              <el-button 
                                type="success" 
                                size="small" 
                                icon="el-icon-plus"
                                :disabled="!selectedArea"
                                @click="showJobPositionDialog()"
                              >
                                Nuevo Puesto
                              </el-button>
                            </div>
                          </div>
                          <div class="card-body">
                            <el-table
                              :data="jobPositions"
                              v-loading="loadingJobPositions"
                              empty-text="Seleccione un área para ver sus puestos"
                              size="small"
                            >
                              <el-table-column prop="name" label="Nombre del Puesto" />
                              <el-table-column prop="users_count" label="Usuarios" width="80" align="center">
                                <template slot-scope="scope">
                                  <el-tag size="mini" :type="scope.row.users_count > 0 ? 'success' : 'info'">
                                    {{ scope.row.users_count }}
                                  </el-tag>
                                </template>
                              </el-table-column>
                              <el-table-column prop="status" label="Estado" width="80" align="center">
                                <template slot-scope="scope">
                                  <el-tag size="mini" :type="scope.row.status ? 'success' : 'danger'">
                                    {{ scope.row.status ? 'Activo' : 'Inactivo' }}
                                  </el-tag>
                                </template>
                              </el-table-column>
                              <el-table-column label="Acciones" width="120" align="center">
                                <template slot-scope="scope">
                                  <el-button-group>
                                    <el-button 
                                      type="primary" 
                                      size="mini" 
                                      icon="el-icon-edit"
                                      @click="showJobPositionDialog(scope.row)"
                                    ></el-button>
                                    <el-button 
                                      type="danger" 
                                      size="mini" 
                                      icon="el-icon-delete"
                                      @click="deleteJobPosition(scope.row)"
                                      :disabled="scope.row.users_count > 0"
                                    ></el-button>
                                  </el-button-group>
                                </template>
                              </el-table-column>
                            </el-table>
                          </div>
                        </div>
                      </div>
                    </div>
                  </el-tab-pane>

                  <!-- Tab 2: Roles -->
                  <el-tab-pane label="Roles" name="roles">
                    <div class="row">
                      <div class="col-12">
                        <div class="card">
                          <div class="card-header">
                            <h3 class="card-title">
                              <i class="fas fa-user-shield"></i>
                              Gestión de Roles
                            </h3>
                            <div class="card-tools">
                              <el-button 
                                type="primary" 
                                icon="el-icon-plus"
                                @click="showRoleDialog()"
                              >
                                Nuevo Rol
                              </el-button>
                            </div>
                          </div>
                          <div class="card-body">
                            <el-table
                              :data="roles"
                              v-loading="loadingRoles"
                              size="small"
                            >
                              <el-table-column prop="name" label="Nombre del Rol" />
                              <el-table-column prop="description" label="Descripción" show-overflow-tooltip />
                              <el-table-column prop="users_count" label="Usuarios" width="100" align="center">
                                <template slot-scope="scope">
                                  <el-tag size="mini" :type="scope.row.users_count > 0 ? 'success' : 'info'">
                                    {{ scope.row.users_count }}
                                  </el-tag>
                                </template>
                              </el-table-column>
                              <el-table-column prop="permissions_count" label="Permisos" width="100" align="center">
                                <template slot-scope="scope">
                                  <el-tag size="mini" type="warning">
                                    {{ scope.row.permissions_count }}
                                  </el-tag>
                                </template>
                              </el-table-column>
                              <el-table-column label="Acciones" width="150" align="center">
                                <template slot-scope="scope">
                                  <el-button-group>
                                    <el-button 
                                      type="info" 
                                      size="mini" 
                                      icon="el-icon-view"
                                      @click="viewRolePermissions(scope.row)"
                                    ></el-button>
                                    <el-button 
                                      type="primary" 
                                      size="mini" 
                                      icon="el-icon-edit"
                                      @click="showRoleDialog(scope.row)"
                                    ></el-button>
                                    <el-button 
                                      type="danger" 
                                      size="mini" 
                                      icon="el-icon-delete"
                                      @click="deleteRole(scope.row)"
                                      :disabled="scope.row.users_count > 0"
                                    ></el-button>
                                  </el-button-group>
                                </template>
                              </el-table-column>
                            </el-table>
                          </div>
                        </div>
                      </div>
                    </div>
                  </el-tab-pane>

                  <!-- Tab 3: Usuarios -->
                  <el-tab-pane label="Usuarios" name="usuarios">
                    <div class="row">
                      <div class="col-12">
                        <div class="card">
                          <div class="card-header">
                            <h3 class="card-title">
                              <i class="fas fa-users"></i>
                              Gestión de Usuarios
                            </h3>
                            <div class="card-tools">
                              <el-button 
                                type="primary" 
                                icon="el-icon-plus"
                                @click="showUserDialog()"
                              >
                                Nuevo Usuario
                              </el-button>
                            </div>
                          </div>
                          <div class="card-body">
                            <el-table
                              :data="users"
                              v-loading="loadingUsers"
                              size="small"
                            >
                              <el-table-column prop="name" label="Nombre" />
                              <el-table-column prop="email" label="Email" />
                              <el-table-column prop="area_name" label="Área" />
                              <el-table-column prop="job_position_name" label="Puesto" />
                              <el-table-column prop="role_name" label="Rol" />
                              <el-table-column prop="type" label="Tipo" width="100">
                                <template slot-scope="scope">
                                  <el-tag size="mini" :type="getUserTypeColor(scope.row.type)">
                                    {{ scope.row.type }}
                                  </el-tag>
                                </template>
                              </el-table-column>
                              <el-table-column label="Acciones" width="120" align="center">
                                <template slot-scope="scope">
                                  <el-button-group>
                                    <el-button 
                                      type="primary" 
                                      size="mini" 
                                      icon="el-icon-edit"
                                      @click="showUserDialog(scope.row)"
                                    ></el-button>
                                    <el-button 
                                      type="danger" 
                                      size="mini" 
                                      icon="el-icon-delete"
                                      @click="deleteUser(scope.row)"
                                    ></el-button>
                                  </el-button-group>
                                </template>
                              </el-table-column>
                            </el-table>
                          </div>
                        </div>
                      </div>
                    </div>
                  </el-tab-pane>

                </el-tabs>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Dialogs -->
    <AreaDialog 
      :visible="areaDialogVisible"
      :area="currentArea"
      :areas="areas"
      @close="closeAreaDialog"
      @save="saveArea"
    />

    <JobPositionDialog 
      :visible="jobPositionDialogVisible"
      :jobPosition="currentJobPosition"
      :selectedArea="selectedArea"
      @close="closeJobPositionDialog"
      @save="saveJobPosition"
    />

    <RoleDialog 
      :visible="roleDialogVisible"
      :role="currentRole"
      :availablePermissions="availablePermissions"
      @close="closeRoleDialog"
      @save="saveRole"
    />

    <UserDialog 
      :visible="userDialogVisible"
      :user="currentUser"
      :areas="areas"
      :jobPositions="allJobPositions"
      :roles="roles"
      @close="closeUserDialog"
      @save="saveUser"
    />

  </div>
</template>

<script>
import AreaDialog from './components/AreaDialog.vue'
import JobPositionDialog from './components/JobPositionDialog.vue'
import RoleDialog from './components/RoleDialog.vue'
import UserDialog from './components/UserDialog.vue'

export default {
  name: 'OrganizationIndex',
  components: {
    AreaDialog,
    JobPositionDialog,
    RoleDialog,
    UserDialog
  },
  data() {
    return {
      // Tab Management
      activeTab: 'organigrama',

      // Loading States
      loadingAreas: false,
      loadingJobPositions: false,
      loadingRoles: false,
      loadingUsers: false,

      // Data Collections
      areas: [],
      areasTree: [],
      jobPositions: [],
      allJobPositions: [],
      roles: [],
      users: [],
      availablePermissions: [],

      // Selected Items
      selectedArea: null,

      // Current Items for Editing
      currentArea: null,
      currentJobPosition: null,
      currentRole: null,
      currentUser: null,

      // Dialog Visibility
      areaDialogVisible: false,
      jobPositionDialogVisible: false,
      roleDialogVisible: false,
      userDialogVisible: false,

      // Tree Configuration
      treeProps: {
        children: 'children',
        label: 'name'
      }
    }
  },

  mounted() {
    this.initializeData()
  },

  methods: {
    /**
     * Initialize component data
     */
    async initializeData() {
      await this.loadAreas()
      await this.loadRoles()
      await this.loadUsers()
      await this.loadAvailablePermissions()
    },

    /**
     * Handle tab click events
     */
    handleTabClick(tab) {
      switch (tab.name) {
        case 'organigrama':
          this.loadAreas()
          break
        case 'roles':
          this.loadRoles()
          break
        case 'usuarios':
          this.loadUsers()
          break
      }
    },

    // ==========================================
    // AREAS MANAGEMENT
    // ==========================================

    /**
     * Load areas from API
     */
    async loadAreas() {
      this.loadingAreas = true
      try {
        const response = await this.$http.get('/organization/areas?hierarchical=true')
        if (response.data.success) {
          this.areas = response.data.data
          this.areasTree = this.buildAreasTree(response.data.data)
        }
      } catch (error) {
        this.$message.error('Error al cargar las áreas')
        console.error(error)
      } finally {
        this.loadingAreas = false
      }
    },

    /**
     * Build tree structure for areas
     */
    buildAreasTree(areas) {
      const tree = []
      const areaMap = {}

      // Create map of areas
      areas.forEach(area => {
        areaMap[area.id] = { ...area, children: [] }
      })

      // Build tree structure
      areas.forEach(area => {
        if (area.parent_id === null) {
          tree.push(areaMap[area.id])
        } else if (areaMap[area.parent_id]) {
          areaMap[area.parent_id].children.push(areaMap[area.id])
        }
      })

      return tree
    },

    /**
     * Handle area node click
     */
    handleAreaClick(area) {
      this.selectedArea = area
      this.loadJobPositionsByArea(area.id)
    },

    /**
     * Custom render for tree nodes
     */
    renderTreeNode(h, { node, data, store }) {
      return (
        <span class="tree-node">
          <span class="tree-node-label">
            <i class={data.has_children ? 'fas fa-sitemap' : 'fas fa-building'}></i>
            {node.label}
            <el-tag size="mini" type="info" style="margin-left: 8px;">
              {data.job_positions_count} puestos
            </el-tag>
          </span>
          <span class="tree-node-actions">
            <el-button
              size="mini"
              type="primary"
              icon="el-icon-plus"
              onClick={() => this.showAreaDialog(data)}
            ></el-button>
            <el-button
              size="mini"
              type="warning"
              icon="el-icon-edit"
              onClick={() => this.showAreaDialog(data, true)}
            ></el-button>
            <el-button
              size="mini"
              type="danger"
              icon="el-icon-delete"
              onClick={() => this.deleteArea(data)}
              disabled={data.has_children || data.job_positions_count > 0}
            ></el-button>
          </span>
        </span>
      )
    },

    /**
     * Show area dialog
     */
    showAreaDialog(parentArea = null, isEdit = false) {
      if (isEdit && parentArea) {
        this.currentArea = { ...parentArea }
      } else {
        this.currentArea = {
          name: '',
          parent_id: parentArea ? parentArea.id : null,
          status: true
        }
      }
      this.areaDialogVisible = true
    },

    /**
     * Close area dialog
     */
    closeAreaDialog() {
      this.areaDialogVisible = false
      this.currentArea = null
    },

    /**
     * Save area
     */
    async saveArea(areaData) {
      try {
        const url = areaData.id
          ? `/organization/areas/${areaData.id}`
          : '/organization/areas'
        const method = areaData.id ? 'put' : 'post'

        const response = await this.$http[method](url, areaData)

        if (response.data.success) {
          this.$message.success(response.data.message)
          this.closeAreaDialog()
          await this.loadAreas()
        }
      } catch (error) {
        this.$message.error('Error al guardar el área')
        console.error(error)
      }
    },

    /**
     * Delete area
     */
    async deleteArea(area) {
      try {
        await this.$confirm(
          `¿Está seguro de eliminar el área "${area.name}"?`,
          'Confirmar eliminación',
          {
            confirmButtonText: 'Eliminar',
            cancelButtonText: 'Cancelar',
            type: 'warning'
          }
        )

        const response = await this.$http.delete(`/organization/areas/${area.id}`)

        if (response.data.success) {
          this.$message.success(response.data.message)
          await this.loadAreas()

          // Clear selection if deleted area was selected
          if (this.selectedArea && this.selectedArea.id === area.id) {
            this.selectedArea = null
            this.jobPositions = []
          }
        }
      } catch (error) {
        if (error !== 'cancel') {
          this.$message.error('Error al eliminar el área')
          console.error(error)
        }
      }
    },

    // ==========================================
    // JOB POSITIONS MANAGEMENT
    // ==========================================

    /**
     * Load job positions by area
     */
    async loadJobPositionsByArea(areaId) {
      this.loadingJobPositions = true
      try {
        const response = await this.$http.get(`/organization/job-positions?area_id=${areaId}`)
        if (response.data.success) {
          this.jobPositions = response.data.data
        }
      } catch (error) {
        this.$message.error('Error al cargar los puestos de trabajo')
        console.error(error)
      } finally {
        this.loadingJobPositions = false
      }
    },

    /**
     * Load all job positions
     */
    async loadAllJobPositions() {
      try {
        const response = await this.$http.get('/organization/job-positions')
        if (response.data.success) {
          this.allJobPositions = response.data.data
        }
      } catch (error) {
        console.error('Error loading all job positions:', error)
      }
    },

    /**
     * Show job position dialog
     */
    showJobPositionDialog(jobPosition = null) {
      if (jobPosition) {
        this.currentJobPosition = { ...jobPosition }
      } else {
        this.currentJobPosition = {
          name: '',
          area_id: this.selectedArea ? this.selectedArea.id : null,
          status: true
        }
      }
      this.jobPositionDialogVisible = true
    },

    /**
     * Close job position dialog
     */
    closeJobPositionDialog() {
      this.jobPositionDialogVisible = false
      this.currentJobPosition = null
    },

    /**
     * Save job position
     */
    async saveJobPosition(jobPositionData) {
      try {
        const url = jobPositionData.id
          ? `/organization/job-positions/${jobPositionData.id}`
          : '/organization/job-positions'
        const method = jobPositionData.id ? 'put' : 'post'

        const response = await this.$http[method](url, jobPositionData)

        if (response.data.success) {
          this.$message.success(response.data.message)
          this.closeJobPositionDialog()

          // Reload job positions for selected area
          if (this.selectedArea) {
            await this.loadJobPositionsByArea(this.selectedArea.id)
          }

          // Reload areas to update counts
          await this.loadAreas()
        }
      } catch (error) {
        this.$message.error('Error al guardar el puesto de trabajo')
        console.error(error)
      }
    },

    /**
     * Delete job position
     */
    async deleteJobPosition(jobPosition) {
      try {
        await this.$confirm(
          `¿Está seguro de eliminar el puesto "${jobPosition.name}"?`,
          'Confirmar eliminación',
          {
            confirmButtonText: 'Eliminar',
            cancelButtonText: 'Cancelar',
            type: 'warning'
          }
        )

        const response = await this.$http.delete(`/organization/job-positions/${jobPosition.id}`)

        if (response.data.success) {
          this.$message.success(response.data.message)

          // Reload job positions for selected area
          if (this.selectedArea) {
            await this.loadJobPositionsByArea(this.selectedArea.id)
          }

          // Reload areas to update counts
          await this.loadAreas()
        }
      } catch (error) {
        if (error !== 'cancel') {
          this.$message.error('Error al eliminar el puesto de trabajo')
          console.error(error)
        }
      }
    },

    // ==========================================
    // ROLES MANAGEMENT
    // ==========================================

    /**
     * Load roles from API
     */
    async loadRoles() {
      this.loadingRoles = true
      try {
        const response = await this.$http.get('/roles')
        if (response.data.success) {
          this.roles = response.data.data
        }
      } catch (error) {
        this.$message.error('Error al cargar los roles')
        console.error(error)
      } finally {
        this.loadingRoles = false
      }
    },

    /**
     * Load available permissions
     */
    async loadAvailablePermissions() {
      try {
        const response = await this.$http.get('/roles/permissions/available')
        if (response.data.success) {
          this.availablePermissions = response.data.data
        }
      } catch (error) {
        console.error('Error loading permissions:', error)
      }
    },

    /**
     * Show role dialog
     */
    showRoleDialog(role = null) {
      if (role) {
        this.currentRole = { ...role }
      } else {
        this.currentRole = {
          name: '',
          description: '',
          permissions: []
        }
      }
      this.roleDialogVisible = true
    },

    /**
     * Close role dialog
     */
    closeRoleDialog() {
      this.roleDialogVisible = false
      this.currentRole = null
    },

    /**
     * Save role
     */
    async saveRole(roleData) {
      try {
        const url = roleData.id ? `/roles/${roleData.id}` : '/roles'
        const method = roleData.id ? 'put' : 'post'

        const response = await this.$http[method](url, roleData)

        if (response.data.success) {
          this.$message.success(response.data.message)
          this.closeRoleDialog()
          await this.loadRoles()
        }
      } catch (error) {
        this.$message.error('Error al guardar el rol')
        console.error(error)
      }
    },

    /**
     * Delete role
     */
    async deleteRole(role) {
      try {
        await this.$confirm(
          `¿Está seguro de eliminar el rol "${role.name}"?`,
          'Confirmar eliminación',
          {
            confirmButtonText: 'Eliminar',
            cancelButtonText: 'Cancelar',
            type: 'warning'
          }
        )

        const response = await this.$http.delete(`/roles/${role.id}`)

        if (response.data.success) {
          this.$message.success(response.data.message)
          await this.loadRoles()
        }
      } catch (error) {
        if (error !== 'cancel') {
          this.$message.error('Error al eliminar el rol')
          console.error(error)
        }
      }
    },

    /**
     * View role permissions
     */
    viewRolePermissions(role) {
      this.$alert(
        `<div>
          <h4>Permisos del rol: ${role.name}</h4>
          <ul>
            ${role.permissions.map(permission => `<li>${permission}</li>`).join('')}
          </ul>
        </div>`,
        'Permisos del Rol',
        {
          dangerouslyUseHTMLString: true,
          confirmButtonText: 'Cerrar'
        }
      )
    },

    // ==========================================
    // USERS MANAGEMENT
    // ==========================================

    /**
     * Load users from API
     */
    async loadUsers() {
      this.loadingUsers = true
      try {
        const response = await this.$http.get('/users/records')
        if (response.data.success) {
          // Enrich user data with organizational info
          this.users = response.data.data.map(user => ({
            ...user,
            area_name: user.job_position ? user.job_position.area.name : '-',
            job_position_name: user.job_position ? user.job_position.name : '-',
            role_name: user.role ? user.role.name : '-'
          }))
        }
      } catch (error) {
        this.$message.error('Error al cargar los usuarios')
        console.error(error)
      } finally {
        this.loadingUsers = false
      }
    },

    /**
     * Show user dialog
     */
    showUserDialog(user = null) {
      // Load all job positions for user form
      this.loadAllJobPositions()

      if (user) {
        this.currentUser = { ...user }
      } else {
        this.currentUser = {
          name: '',
          email: '',
          password: '',
          password_confirmation: '',
          establishment_id: null,
          job_position_id: null,
          role_id: null,
          type: 'seller'
        }
      }
      this.userDialogVisible = true
    },

    /**
     * Close user dialog
     */
    closeUserDialog() {
      this.userDialogVisible = false
      this.currentUser = null
    },

    /**
     * Save user
     */
    async saveUser(userData) {
      try {
        const url = userData.id ? `/users/${userData.id}` : '/users'
        const method = userData.id ? 'put' : 'post'

        const response = await this.$http[method](url, userData)

        if (response.data.success) {
          this.$message.success(response.data.message)
          this.closeUserDialog()
          await this.loadUsers()
        }
      } catch (error) {
        this.$message.error('Error al guardar el usuario')
        console.error(error)
      }
    },

    /**
     * Delete user
     */
    async deleteUser(user) {
      try {
        await this.$confirm(
          `¿Está seguro de eliminar el usuario "${user.name}"?`,
          'Confirmar eliminación',
          {
            confirmButtonText: 'Eliminar',
            cancelButtonText: 'Cancelar',
            type: 'warning'
          }
        )

        const response = await this.$http.delete(`/users/${user.id}`)

        if (response.data.success) {
          this.$message.success(response.data.message)
          await this.loadUsers()
        }
      } catch (error) {
        if (error !== 'cancel') {
          this.$message.error('Error al eliminar el usuario')
          console.error(error)
        }
      }
    },

    // ==========================================
    // UTILITY METHODS
    // ==========================================

    /**
     * Get user type color for tags
     */
    getUserTypeColor(type) {
      const colors = {
        'admin': 'danger',
        'seller': 'success',
        'integrator': 'warning'
      }
      return colors[type] || 'info'
    },

    /**
     * Format date for display
     */
    formatDate(date) {
      if (!date) return '-'
      return new Date(date).toLocaleDateString('es-ES')
    },

    /**
     * Check if user has permission
     */
    hasPermission(permission) {
      // This would integrate with the actual permission system
      return true // Placeholder
    }
  }
}
</script>

<style scoped>
.organization-container {
  min-height: 100vh;
}

.content-header {
  background-color: #f4f4f4;
  padding: 15px 0;
  margin-bottom: 20px;
}

.tree-node {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: space-between;
  font-size: 14px;
  padding-right: 8px;
}

.tree-node-label {
  display: flex;
  align-items: center;
  gap: 8px;
}

.tree-node-label i {
  color: #409eff;
}

.tree-node-actions {
  display: none;
}

.tree-node:hover .tree-node-actions {
  display: flex;
  gap: 4px;
}

.el-tree-node__content:hover {
  background-color: #f5f7fa;
}

.card {
  box-shadow: 0 2px 4px rgba(0,0,0,.12), 0 0 6px rgba(0,0,0,.04);
  border: none;
}

.card-header {
  background-color: #f8f9fa;
  border-bottom: 1px solid #dee2e6;
  padding: 15px 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.card-title {
  margin: 0;
  font-size: 16px;
  font-weight: 600;
  color: #495057;
}

.card-title i {
  margin-right: 8px;
  color: #6c757d;
}

.card-body {
  padding: 20px;
}

.el-tabs--border-card {
  box-shadow: 0 2px 4px rgba(0,0,0,.12), 0 0 6px rgba(0,0,0,.04);
}

.el-tab-pane {
  padding: 0;
}

.el-table {
  border: 1px solid #ebeef5;
}

.el-table th {
  background-color: #fafafa;
  color: #606266;
  font-weight: 600;
}

.el-button-group .el-button {
  margin: 0;
}

.text-muted {
  color: #6c757d !important;
  font-weight: normal;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .tree-node-actions {
    display: flex;
  }

  .card-header {
    flex-direction: column;
    gap: 10px;
    align-items: stretch;
  }

  .card-tools {
    text-align: center;
  }
}

/* Loading states */
.el-loading-mask {
  background-color: rgba(255, 255, 255, 0.9);
}

/* Custom tag styles */
.el-tag {
  border-radius: 4px;
}

/* Button group spacing */
.el-button-group {
  display: inline-flex;
}

/* Tree custom styles */
.el-tree {
  background-color: transparent;
}

.el-tree-node__content {
  height: 40px;
  border-radius: 4px;
  margin: 2px 0;
}

.el-tree-node__expand-icon {
  color: #c0c4cc;
}

.el-tree-node__expand-icon.expanded {
  transform: rotate(90deg);
}

/* Dialog custom styles */
.el-dialog__header {
  background-color: #f8f9fa;
  padding: 20px 20px 10px;
}

.el-dialog__title {
  font-weight: 600;
  color: #495057;
}

.el-dialog__body {
  padding: 20px;
}

/* Form styles */
.el-form-item__label {
  font-weight: 600;
  color: #495057;
}

.el-input__inner,
.el-textarea__inner,
.el-select .el-input__inner {
  border-radius: 4px;
}

/* Status indicators */
.status-active {
  color: #67c23a;
}

.status-inactive {
  color: #f56c6c;
}

/* Breadcrumb styles */
.breadcrumb {
  background-color: transparent;
  padding: 0;
  margin: 0;
}

.breadcrumb-item a {
  color: #007bff;
  text-decoration: none;
}

.breadcrumb-item a:hover {
  text-decoration: underline;
}

.breadcrumb-item.active {
  color: #6c757d;
}
</style>
