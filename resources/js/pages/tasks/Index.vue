<script setup>
import { defineProps, ref } from 'vue';
import { useForm, Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardHeader, CardTitle, CardContent, CardFooter } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';

const breadcrumbs = [
    {
        title: 'Tasks',
        href: '/tasks',
    }
];

const { tasks, filters, user } = defineProps({
    tasks: Array,
    filters: Object,
    user: Object
});

const form = useForm({
    title: '',
    description: '',
    status: 'pending',
    due_date: '',
});

const editingTask = ref(null)
const isEditModalOpen = ref(false)

const isCreateModalOpen = ref(false)

const editForm = useForm({
  title: '',
  description: '',
  status: 'pending',
  due_date: ''
})

const addTask = () => {
    form.post('/tasks', {
        onSuccess: () => {
            closeCreateModal()
        }
    });
};

const deleteTask = (task) => {
    useForm({}).delete(`/tasks/${task.id}`, {
        onSuccess: () => {
        }
    });
};

const openCreateModal = () => {
    form.reset()
    isCreateModalOpen.value = true
}

const closeCreateModal = () => {
    isCreateModalOpen.value = false
    form.reset()
}

const editTask = (task) => {
  editingTask.value = task
  editForm.title = task.title
  editForm.description = task.description
  editForm.status = task.status
  editForm.due_date = task.due_date
  isEditModalOpen.value = true
}

const updateTask = () => {
  editForm.put(`/tasks/${editingTask.value.id}`, {
    onSuccess: () => {
      isEditModalOpen.value = false
      editingTask.value = null
      editForm.reset()
    }
  })
}

const confirmDelete = (task) => {
  if (confirm(`¿Estás seguro de eliminar la tarea "${task.title}"?`)) {
    deleteTask(task)
  }
}

const getStatusVariant = (status) => {
  const variants = {
    'pending': 'secondary',
    'in-progress': 'default', 
    'completed': 'default'
  }
  return variants[status] || 'secondary'
}

const formatDate = (dateString) => {
  if (!dateString) return ''
  
  // Asegurar formato ISO para evitar problemas de timezone
  const date = new Date(dateString + 'T00:00:00')
  
  return date.toLocaleDateString('es-AR', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    timeZone: 'UTC' // Forzar timezone UTC para consistencia
  })
}

const filterByStatus = (status) => {
  const url = new URL(window.location.href)
  url.searchParams.set('status', status)
  window.location.href = url.toString()
}

const canEditTask = (task) => {
  if (!filters) return false
  return (filters.userPermissions?.canEditAll || 
          (filters.userPermissions?.canEditOwn && task.user_id === user.id))
}

const canDeleteTask = (task) => {
  if (!filters) return false
  return (filters.userPermissions?.canDeleteAll || 
          (filters.userPermissions?.canDeleteOwn && task.user_id === user.id))
}
</script>

<template>
    <Head title="Tasks" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <!-- Filtros -->
        <div class="mb-6 flex flex-col md:flex-row gap-4 items-start md:items-center justify-between">
            <div class="flex flex-wrap gap-2">
                <Button 
                    @click="filterByStatus('all')" 
                    :variant="filters?.status === 'all' ? 'default' : 'outline'"
                    size="sm"
                >
                    Todas
                </Button>
                <Button 
                    @click="filterByStatus('pending')" 
                    :variant="filters?.status === 'pending' ? 'default' : 'outline'"
                    size="sm"
                >
                    Pendientes
                </Button>
                <Button 
                    @click="filterByStatus('in-progress')" 
                    :variant="filters?.status === 'in-progress' ? 'default' : 'outline'"
                    size="sm"
                >
                    En Progreso
                </Button>
                <Button 
                    @click="filterByStatus('completed')" 
                    :variant="filters?.status === 'completed' ? 'default' : 'outline'"
                    size="sm"
                >
                    Completadas
                </Button>
            </div>
            
            <Button 
                v-if="filters?.userPermissions?.canCreate" 
                @click="openCreateModal" 
                class="w-full md:w-auto"
            >
                + Nueva Tarea
            </Button>
        </div>

        <div class="tasks-grid">
            <Card v-for="task in tasks" :key="task.id" class="task-card shadow-sm hover:shadow-md transition-shadow">
                <CardHeader>
                    <CardTitle class="text-lg font-semibold">{{ task.title }}</CardTitle>
                </CardHeader>
                
                <CardContent class="space-y-3">
                    <p class="text-gray-600 text-sm">{{ task.description || 'Sin descripción' }}</p>
                    
                    <div class="flex items-center gap-2">
                        <Badge :variant="getStatusVariant(task.status)">
                            {{ task.status }}
                        </Badge>
                    </div>
                    
                    <div v-if="task.due_date" class="text-sm text-gray-500">
                        <strong>Vencimiento:</strong> {{ formatDate(task.due_date) }}
                    </div>
                    
                    <div v-if="task.user" class="text-sm text-gray-500">
                        <strong>Creado por:</strong> {{ task.user.name }}
                    </div>
                </CardContent>
                
                <CardFooter class="flex gap-2 pt-3" v-if="canEditTask(task) || canDeleteTask(task)">
                    <Button 
                        v-if="canEditTask(task)"
                        variant="outline" 
                        size="sm"
                        @click="editTask(task)"
                        class="flex-1"
                    >
                        Editar
                    </Button>
                    
                    <Button 
                        v-if="canDeleteTask(task)"
                        variant="destructive" 
                        size="sm"
                        @click="confirmDelete(task)"
                        class="flex-1"
                    >
                        Eliminar
                    </Button>
                </CardFooter>
            </Card>
        </div>

        <!-- Modal de creación -->
        <div v-if="isCreateModalOpen" class="modal-overlay fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <Card class="w-full max-w-md mx-4">
                <CardHeader>
                    <CardTitle>Nueva Tarea</CardTitle>
                </CardHeader>
                
                <CardContent class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Título *</label>
                        <input 
                            v-model="form.title" 
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            type="text"
                            placeholder="Ingrese el título de la tarea"
                            required
                        />
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">Descripción</label>
                        <textarea 
                            v-model="form.description" 
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            rows="3"
                            placeholder="Ingrese una descripción (opcional)"
                        ></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">Estado</label>
                        <select 
                            v-model="form.status" 
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                            <option value="pending">Pendiente</option>
                            <option value="in-progress">En Progreso</option>
                            <option value="completed">Completado</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">Fecha de Vencimiento</label>
                        <input 
                            v-model="form.due_date" 
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            type="date"
                        />
                    </div>
                </CardContent>
                
                <CardFooter class="flex gap-2">
                    <Button 
                        variant="outline" 
                        @click="closeCreateModal"
                        class="flex-1"
                    >
                        Cancelar
                    </Button>
                    
                    <Button 
                        @click="addTask"
                        :disabled="form.processing || !form.title"
                        class="flex-1"
                    >
                        {{ form.processing ? 'Creando...' : 'Crear Tarea' }}
                    </Button>
                </CardFooter>
            </Card>
        </div>

        <div v-if="isEditModalOpen" class="modal-overlay fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <Card class="w-full max-w-md mx-4">
                <CardHeader>
                    <CardTitle>Editar Tarea</CardTitle>
                </CardHeader>
                
                <CardContent class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Título</label>
                        <input 
                            v-model="editForm.title" 
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            type="text"
                        />
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">Descripción</label>
                        <textarea 
                            v-model="editForm.description" 
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            rows="3"
                        ></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">Estado</label>
                        <select 
                            v-model="editForm.status" 
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                            <option value="pending">Pendiente</option>
                            <option value="in-progress">En Progreso</option>
                            <option value="completed">Completado</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-1">Fecha de Vencimiento</label>
                        <input 
                            v-model="editForm.due_date" 
                            class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            type="date"
                        />
                    </div>
                </CardContent>
                
                <CardFooter class="flex gap-2">
                    <Button 
                        variant="outline" 
                        @click="isEditModalOpen = false"
                        class="flex-1"
                    >
                        Cancelar
                    </Button>
                    
                    <Button 
                        @click="updateTask"
                        :disabled="editForm.processing"
                        class="flex-1"
                    >
                        {{ editForm.processing ? 'Guardando...' : 'Actualizar' }}
                    </Button>
                </CardFooter>
            </Card>
        </div>
    </AppLayout>
</template>

<style scoped>
.tasks-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 1.5rem;
  margin-top: 2rem;
}

@media (max-width: 768px) {
  .tasks-grid {
    grid-template-columns: 1fr;
    gap: 1rem;
  }
}

@media (min-width: 769px) and (max-width: 1024px) {
  .tasks-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

.task-card {
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
}

.modal-overlay {
  backdrop-filter: blur(2px);
}
</style>
