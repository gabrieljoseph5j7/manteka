<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { dashboard } from '@/routes';

const form = useForm({
    nombre: '',
    descripcion: '',
    marca: '',
    modelo: '',
    numero_serie: '',
    propietario: '',
    f_ingreso: '',
    f_entrega: '',
});

const submit = () => {
    form.post('/equipos');
};

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Equipos', href: '/equipos' },
            { title: 'Crear', href: '/equipos/create' },
        ],
    },
});
</script>

<template>
    <Head title="Crear equipo" />

    <div class="p-6">
        <div class="mx-auto max-w-2xl rounded-xl border border-sidebar-border bg-background p-6 shadow-sm">
            <h1 class="mb-6 text-2xl font-bold">Nuevo equipo</h1>

            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="mb-1 block text-sm font-medium">Nombre</label>
                    <input v-model="form.nombre" type="text" class="w-full rounded-md border px-3 py-2" />
                    <p v-if="form.errors.nombre" class="mt-1 text-sm text-red-600">{{ form.errors.nombre }}</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Descripción</label>
                    <textarea v-model="form.descripcion" class="w-full rounded-md border px-3 py-2"></textarea>
                    <p v-if="form.errors.descripcion" class="mt-1 text-sm text-red-600">{{ form.errors.descripcion }}</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Marca</label>
                    <input v-model="form.marca" type="text" class="w-full rounded-md border px-3 py-2" />
                    <p v-if="form.errors.marca" class="mt-1 text-sm text-red-600">{{ form.errors.marca }}</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Modelo</label>
                    <input v-model="form.modelo" type="text" class="w-full rounded-md border px-3 py-2" />
                    <p v-if="form.errors.modelo" class="mt-1 text-sm text-red-600">{{ form.errors.modelo }}</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Número de serie</label>
                    <input v-model="form.numero_serie" type="text" class="w-full rounded-md border px-3 py-2" />
                    <p v-if="form.errors.numero_serie" class="mt-1 text-sm text-red-600">{{ form.errors.numero_serie }}</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Propietario</label>
                    <input v-model="form.propietario" type="text" class="w-full rounded-md border px-3 py-2" />
                    <p v-if="form.errors.propietario" class="mt-1 text-sm text-red-600">{{ form.errors.propietario }}</p>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Fecha de ingreso</label>
                    <input v-model="form.f_ingreso" type="date" class="w-full rounded-md border px-3 py-2" />
                    <p v-if="form.errors.f_ingreso" class="mt-1 text-sm text-red-600">{{ form.errors.f_ingreso }}</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Fecha de entrega</label>
                    <input v-model="form.f_entrega" type="date" class="w-full rounded-md border px-3 py-2" />
                    <p v-if="form.errors.f_entrega" class="mt-1 text-sm text-red-600">{{ form.errors.f_entrega }}</p>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:opacity-90 disabled:opacity-50"
                >
                    Guardar equipo
                </button>
            </form>
        </div>
    </div>
</template>