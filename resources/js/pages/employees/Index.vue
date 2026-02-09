<script setup lang="ts">
import { Head, Link, usePage, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import Button from '@/components/ui/button/Button.vue';
import { route } from 'ziggy-js';
import { Tooltip, TooltipContent, TooltipTrigger } from '@/components/ui/tooltip'
import { Pencil, Trash2, FilePlus } from 'lucide-vue-next';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';

interface Employee {
    id: number,
    name: string,
    phone_number: string,
    email: string,
    street: string,
    street_number: string,
    neighborhood: string,
    postal_code: string,
    city: string,
    state: string,
    country: string,
    department: string,
    position: string,
    start_date: Date,
    status: boolean,
}

interface Props {
    employees: Employee[];
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Empleados',
        href: '/employees'
    },
];

const handleDelete = (id: number) => {
    if (confirm('¿Está seguro(a) de eliminar este empleado?')) {
        router.delete(route('employees.destroy', { id }));
    }
}

</script>

<template>

    <Head title="Empleados" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-2">
            <h4 class="scroll-m-20 text-xl font-semibold tracking-tight">
                Lista de empleados registrados
            </h4>
            <p class="text-sm text-muted-foreground">
                Desde aquí, dé clic en el botón de la acción que quiera realizar para poder manejar la información del empleado(a)
            </p>
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>ID</TableHead>
                        <TableHead>Nombre</TableHead>
                        <TableHead>Teléfono</TableHead>
                        <TableHead>Email</TableHead>
                        <TableHead colspan="7" class="text-center">
                            Domicilio
                        </TableHead>
                        <TableHead>Departamento</TableHead>
                        <TableHead>Puesto</TableHead>
                        <TableHead>Fecha ingreso</TableHead>
                        <TableHead>Estatus</TableHead>
                        <TableHead class="text-center">Acciones</TableHead>
                    </TableRow>
                    <TableRow>
                        <TableHead />
                        <TableHead />
                        <TableHead />
                        <TableHead />
                        <TableHead>Calle</TableHead>
                        <TableHead>No.</TableHead>
                        <TableHead>Colonia</TableHead>
                        <TableHead>CP</TableHead>
                        <TableHead>Ciudad</TableHead>
                        <TableHead>Estado</TableHead>
                        <TableHead>País</TableHead>
                        <TableHead />
                        <TableHead />
                        <TableHead />
                        <TableHead />
                        <TableHead />
                    </TableRow>
                </TableHeader>

                <TableBody>
                    <TableRow v-if="props.employees.length === 0">
                        <TableCell colspan="100%" class="text-center text-muted">
                            No hay empleados registrados
                        </TableCell>
                    </TableRow>

                    <TableRow v-else v-for="employee in props.employees" :key="employee.id">
                        <TableCell>{{ employee.id }}</TableCell>
                        <TableCell>{{ employee.name }}</TableCell>
                        <TableCell>{{ employee.phone_number }}</TableCell>
                        <TableCell>{{ employee.email }}</TableCell>
                        <TableCell>{{ employee.street }}</TableCell>
                        <TableCell>{{ employee.street_number }}</TableCell>
                        <TableCell>{{ employee.neighborhood }}</TableCell>
                        <TableCell>{{ employee.postal_code }}</TableCell>
                        <TableCell>{{ employee.city }}</TableCell>
                        <TableCell>{{ employee.state }}</TableCell>
                        <TableCell>{{ employee.country }}</TableCell>
                        <TableCell>{{ employee.department }}</TableCell>
                        <TableCell>{{ employee.position }}</TableCell>
                        <TableCell>{{ employee.start_date }}</TableCell>
                        <TableCell>
                            {{ employee.status ? 'Activo' : 'Inactivo' }}
                        </TableCell>

                        <TableCell class="text-center space-x-2">
                            <Tooltip>
                                <TooltipTrigger as-child>
                                    <Button as-child>
                                        <Link :href="`/employees/${employee.id}/edit`">
                                            <Pencil />
                                        </Link>
                                    </Button>
                                </TooltipTrigger>
                                <TooltipContent>
                                    <p>Editar</p>
                                </TooltipContent>
                            </Tooltip>

                            <Tooltip>
                                <TooltipTrigger as-child>
                                    <Button @click="handleDelete(employee.id)">
                                        <Trash2 />
                                    </Button>
                                </TooltipTrigger>
                                <TooltipContent>
                                    <p>Eliminar</p>
                                </TooltipContent>
                            </Tooltip>
                        </TableCell>
                    </TableRow>
                </TableBody>

            </Table>
            <div class="mt-6">
                <Link href="/employees/create">
                    <Button>
                        <FilePlus /> Registrar un nuevo empleado
                    </Button>
                </Link>
            </div>

        </div>
    </AppLayout>
</template>
