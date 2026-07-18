<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard } from '@/routes';

interface Cliente {
    id: number;
    nombres: string;
    apellidos: string;
    numero_cedula: string;
    telefono: string;
    email: string | null;
    direccion: string | null;
}

defineProps<{
    clientes: Cliente[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Clientes', href: '/clientes' },
        ],
    },
});
</script>

<template>
    <Head title="Clientes" />

    <div class="p-6">
        <div class="rounded-xl border border-sidebar-border bg-background shadow-sm">
            <div class="flex items-center justify-between border-b border-sidebar-border p-6">
                <h1 class="text-2xl font-bold">Clientes</h1>
                <Link
                    href="/clientes/create"
                    class="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:opacity-90"
                >
                    Agregar cliente
                </Link>
            </div>

            <div class="overflow-x-auto p-6">
                <table class="min-w-full divide-y divide-sidebar-border">
                    <thead>
                        <tr class="bg-muted">
                            <th class="px-4 py-3 text-left font-semibold">ID</th>
                            <th class="px-4 py-3 text-left font-semibold">Nombres</th>
                            <th class="px-4 py-3 text-left font-semibold">Apellidos</th>
                            <th class="px-4 py-3 text-left font-semibold">Cédula</th>
                            <th class="px-4 py-3 text-left font-semibold">Teléfono</th>
                            <th class="px-4 py-3 text-left font-semibold">Email</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="cliente in clientes"
                            :key="cliente.id"
                            class="border-b border-sidebar-border hover:bg-muted/50 transition"
                        >
                            <td class="px-4 py-3">{{ cliente.id }}</td>
                            <td class="px-4 py-3">{{ cliente.nombres }}</td>
                            <td class="px-4 py-3">{{ cliente.apellidos }}</td>
                            <td class="px-4 py-3">{{ cliente.numero_cedula }}</td>
                            <td class="px-4 py-3">{{ cliente.telefono }}</td>
                            <td class="px-4 py-3">{{ cliente.email ?? '—' }}</td>
                        </tr>

                        <tr v-if="clientes.length === 0">
                            <td colspan="6" class="py-8 text-center text-muted-foreground">
                                No hay clientes registrados.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>