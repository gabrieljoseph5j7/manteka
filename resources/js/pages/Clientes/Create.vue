<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { dashboard } from '@/routes';

const form = useForm({
    nombres: '',
    apellidos: '',
    numero_cedula: '',
    telefono: '',
    email: '',
    direccion: '',
});

const submit = () => {
    form.post('/clientes');
};

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Clientes', href: '/clientes' },
            { title: 'Crear', href: '/clientes/create' },
        ],
    },
});
</script>

<template>
    <Head title="Crear cliente" />

    <div class="p-6">
        <div class="mx-auto max-w-2xl rounded-xl border border-sidebar-border bg-background p-6 shadow-sm">
            <h1 class="mb-6 text-2xl font-bold">Nuevo cliente</h1>

            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="mb-1 block text-sm font-medium">Nombres</label>
                    <input v-model="form.nombres" type="text" class="w-full rounded-md border px-3 py-2" />
                    <p v-if="form.errors.nombres" class="mt-1 text-sm text-red-600">{{ form.errors.nombres }}</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Apellidos</label>
                    <input v-model="form.apellidos" type="text" class="w-full rounded-md border px-3 py-2" />
                    <p v-if="form.errors.apellidos" class="mt-1 text-sm text-red-600">{{ form.errors.apellidos }}</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Número de cédula</label>
                    <input v-model="form.numero_cedula" type="text" class="w-full rounded-md border px-3 py-2" />
                    <p v-if="form.errors.numero_cedula" class="mt-1 text-sm text-red-600">{{ form.errors.numero_cedula }}</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Teléfono</label>
                    <input v-model="form.telefono" type="text" class="w-full rounded-md border px-3 py-2" />
                    <p v-if="form.errors.telefono" class="mt-1 text-sm text-red-600">{{ form.errors.telefono }}</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Email (opcional)</label>
                    <input v-model="form.email" type="email" class="w-full rounded-md border px-3 py-2" />
                    <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Dirección (opcional)</label>
                    <input v-model="form.direccion" type="text" class="w-full rounded-md border px-3 py-2" />
                    <p v-if="form.errors.direccion" class="mt-1 text-sm text-red-600">{{ form.errors.direccion }}</p>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:opacity-90 disabled:opacity-50"
                >
                    Guardar cliente
                </button>
            </form>
        </div>
    </div>
</template>