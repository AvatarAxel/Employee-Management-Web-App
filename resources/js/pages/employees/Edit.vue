<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import { type BreadcrumbItem } from '@/types'
import Label from '@/components/ui/label/Label.vue'
import Input from '@/components/ui/input/Input.vue'
import Button from '@/components/ui/button/Button.vue'
import { route } from 'ziggy-js'
import { Calendar } from '@/components/ui/calendar'
import { CalendarPlus, ArrowLeftIcon } from 'lucide-vue-next';
import { Ref, ref, watch } from 'vue'
import { countries } from '@/data/countries'
import type { DateValue } from '@internationalized/date'
import { getLocalTimeZone } from '@internationalized/date'
import { Popover, PopoverContent, PopoverTrigger } from '@/components/ui/popover'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue, } from '@/components/ui/select'
import { FieldDescription, FieldGroup, FieldLegend, FieldSeparator } from '@/components/ui/field'
import { Tooltip, TooltipContent, TooltipTrigger } from '@/components/ui/tooltip'

const startDate = ref(null) as Ref<DateValue | null>

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Registrar empleado',
        href: '/employees/create',
    },
]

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
    start_date: string,
    status: boolean,
}

const props = defineProps<{ employee: Employee }>();

const form = useForm({
    name: props.employee.name,
    phone_number: props.employee.phone_number,
    email: props.employee.email,
    street: props.employee.street,
    street_number: props.employee.street_number,
    neighborhood: props.employee.neighborhood,
    postal_code: props.employee.postal_code,
    city: props.employee.city,
    state: props.employee.state,
    country: props.employee.country,
    department: props.employee.department,
    position: props.employee.position,
    start_date: props.employee.start_date,
    status: props.employee.status,
})

const handleDateSelect = (value: DateValue | null, close: () => void) => {
    if (!value) return
    form.start_date = value
        .toDate(getLocalTimeZone())
        .toISOString()
        .slice(0, 10)

    close()
}

const statusSelect = ref('')

watch(
    () => props.employee?.status,
    (val) => {
        statusSelect.value = String(val)
    },
    { immediate: true }
)


const handleSubmit = () => {
    form.status = statusSelect.value === 'true'
    form.put(route('employees.update', { employee: props.employee }));
}

</script>

<template>

    <Head title="Actualizar información del empleado" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-4">
            <Tooltip>
                <TooltipTrigger as-child>
                    <Button variant="outline" size="icon" class="rounded-full my-4" as-child>
                        <a href="/employees" title="Regresar">
                            <ArrowLeftIcon />
                        </a>
                    </Button>
                </TooltipTrigger>
                <TooltipContent>
                    <p>Regresar</p>
                </TooltipContent>
            </Tooltip>

            <form @submit.prevent="handleSubmit" class="w-8/12 space-y-4">
                <FieldGroup>
                    <h4 class="scroll-m-20 text-xl font-semibold tracking-tight">
                        Actualizar información del empleado
                    </h4>
                    <FieldDescription>
                        Ingrese los datos actualizados del personal y dé clic en <span class="font-semibold"> Guardar
                            Cambios
                        </span> para finalizar
                    </FieldDescription>
                    <FieldLegend>Datos personales</FieldLegend>
                    <div class="space-y-2">
                        <Label for="name">Nombre completo</Label>
                        <Input id="name" v-model="form.name" type="text" maxlength="60"
                            placeholder="Ej. Mauricio Rojas Soto"> </Input>
                        <div class="textsm text-red-600" v-if="form.errors.name"> {{ form.errors.name }} </div>
                    </div>

                    <div class="space-y-2">
                        <Label for="phone_number">Teléfono de contacto</Label>
                        <Input id="phone_number" v-model="form.phone_number" type="tel" maxlength="10"
                            placeholder="Ej. 2282974215"
                            @input="form.phone_number = form.phone_number.replace(/[^0-9]/g, '')" />
                        <div class="textsm text-red-600" v-if="form.errors.phone_number"> {{
                            form.errors.phone_number }}
                        </div>
                    </div>

                    <div class="space-y-2">
                        <Label for="email">Email de contacto</Label>
                        <Input id="email" v-model="form.email" type="email" placeholder="email@example.com"
                            maxlength="50"> </Input>
                        <div class="textsm text-red-600" v-if="form.errors.email"> {{ form.errors.email }} </div>
                    </div>
                    <FieldSeparator />
                    <FieldLegend>Domicilio</FieldLegend>

                    <Select v-model="form.country">
                        <SelectTrigger id="country">
                            <SelectValue placeholder="Selecciona un país" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem v-for="country in countries" :key="country.value" :value="country.label">
                                {{ country.label }}
                            </SelectItem>
                        </SelectContent>
                    </Select>

                    <div class="space-y-2">
                        <Label for="state">Estado</Label>
                        <Input id="state" v-model="form.state" type="text" placeholder="Ej. Jalisco" maxlength="30">
                        </Input>
                        <div class="textsm text-red-600" v-if="form.errors.state"> {{ form.errors.state }} </div>
                    </div>

                    <div class="space-y-2">
                        <Label for="city">Ciudad</Label>
                        <Input id="city" v-model="form.city" type="text" placeholder="Ej. Guadalajara" maxlength="25">
                        </Input>
                        <div class="textsm text-red-600" v-if="form.errors.city"> {{ form.errors.city }} </div>
                    </div>

                    <div class="space-y-2">
                        <Label for="postal_code">Código postal</Label>
                        <Input id="postal_code" v-model="form.postal_code" type="text" placeholder="Ej. 58012"
                            maxlength="5" @input="form.postal_code = form.postal_code.replace(/[^0-9]/g, '')">
                        </Input>
                        <div class="textsm text-red-600" v-if="form.errors.postal_code"> {{ form.errors.postal_code
                            }}
                        </div>
                    </div>

                    <div class="space-y-2">
                        <Label for="neighborhood">Colonia</Label>
                        <Input id="neighborhood" v-model="form.neighborhood" type="text" placeholder="Ej. Revolución"
                            maxlength="40">
                        </Input>
                        <div class="textsm text-red-600" v-if="form.errors.neighborhood"> {{
                            form.errors.neighborhood }}
                        </div>
                    </div>

                    <div class="space-y-2">
                        <Label for="street">Calle</Label>
                        <Input id="street" v-model="form.street" type="text" placeholder="Ej. Constitución"
                            maxlength="30"> </Input>
                        <div class="textsm text-red-600" v-if="form.errors.street"> {{ form.errors.street }} </div>
                    </div>

                    <div class="space-y-2">
                        <Label for="street_number">Numero</Label>
                        <Input id="street_number" v-model="form.street_number" type="text" placeholder="Ej. 45"
                            maxlength="6" @input="form.street_number = form.street_number.replace(/[^0-9]/g, '')">
                        </Input>
                        <div class="textsm text-red-600" v-if="form.errors.street_number"> {{
                            form.errors.street_number
                            }}
                        </div>
                    </div>

                    <FieldSeparator />

                    <FieldLegend>Información laboral</FieldLegend>
                    <div class="space-y-2">
                        <Label for="department">Departamento</Label>
                        <Input id="department" v-model="form.department" type="text" placeholder="Ej. Recursos humanos"
                            maxlength="50">
                        </Input>
                        <div class="textsm text-red-600" v-if="form.errors.department"> {{ form.errors.department }}
                        </div>
                    </div>

                    <div class="space-y-2">
                        <Label for="position">Puesto</Label>
                        <Input id="position" v-model="form.position" type="text" placeholder="Ej. Gerente"
                            maxlength="50"> </Input>
                        <div class="textsm text-red-600" v-if="form.errors.position"> {{ form.errors.position }} </div>
                    </div>

                    <div class="space-y-2">
                        <Label for="start_date" class="px-1">
                            Seleccione una fecha de ingreso
                        </Label>
                        <Popover v-slot="{ close }">
                            <PopoverTrigger as-child>
                                <Button id="start_date" variant="outline" class="w-48 justify-between font-normal">
                                    {{ form.start_date ?? 'Selecciona una fecha' }}
                                    <CalendarPlus />
                                </Button>
                            </PopoverTrigger>
                            <PopoverContent class="w-auto overflow-hidden p-0" align="start">
                                <Calendar :model-value="startDate" layout="month-and-year" @update:model-value="(value) => {
                                    if (value) {
                                        handleDateSelect(value, close)
                                    }
                                }" />
                            </PopoverContent>
                        </Popover>
                        <div class="text-sm text-red-600" v-if="form.errors.start_date">
                            {{ form.errors.start_date }}
                        </div>
                    </div>

                    <div class="space-y-2">
                        <Label for="status">Estatus del empleado</Label>
                        <Select v-model="statusSelect">
                            <SelectTrigger id="status">
                                <SelectValue placeholder="Selecciona un estatus" />
                            </SelectTrigger>

                            <SelectContent>
                                <SelectItem value="true">Activo</SelectItem>
                                <SelectItem value="false">Inactivo</SelectItem>
                            </SelectContent>
                        </Select>
                        <div class="text-sm text-red-600" v-if="form.errors.status">
                            {{ form.errors.status }}
                        </div>
                    </div>

                    <Button type="submit" :disabled="form.processing">Guardar Cambios</Button>
                </FieldGroup>
            </form>
        </div>
    </AppLayout>

</template>