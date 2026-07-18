<script setup lang="ts">
import {Head, Link} from '@inertiajs/vue3';
import {dashboard} from '@/routes';

interface Equipo {
    id: number;
    nombre: string;
    descripcion: string;
    marca: string;
    modelo: string;
    numero_serie: string;
    propietario: string;
    f_ingreso: string;
    f_entrega: string | null;
}
defineProps<{
    equipos: Equipo[];
}>();
defineOptions({
    layout: {

        breadcrumbs: [

            {

                title: 'Dashboard',
                href: dashboard(),
            },
            {

                title: 'Equipos',
                href: dashboard(),
            },
        ],
    },
});
</script>
<template>
    <Head title="Equipos" />

    <div class="p-6">
        <div class="rounded-xl border border-sidebar-border bg-background shadow-sm">
            <div class="flex items-center justify-between border-b border-sidebar-border p-6">
                <h1 class="text-2xl font-bold">
                    Equipos
                </h1>
                <Link
                    href="/equipos/create"
                    class="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:opacity-90"
                >
                    Agregar equipo
                </Link>
            </div>

            <div class="overflow-x-auto p-6">
                <table class="min-w-full divide-y divide-sidebar-border">
                    <thead>
                        <tr class="bg-muted">
                            <th class="px-4 py-3 text-left font-semibold">ID</th>
                            <th class="px-4 py-3 text-left font-semibold">Nombre</th>
                            <th class="px-4 py-3 text-left font-semibold">Descripción</th>
                            <th class="px-4 py-3 text-left font-semibold">Marca</th>
                            <th class="px-4 py-3 text-left font-semibold">Modelo</th>
                            <th class="px-4 py-3 text-left font-semibold">Número de Serie</th>
                            <th class="px-4 py-3 text-left font-semibold">Propietario</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="equipo in equipos"
                            :key="equipo.id"
                            class="border-b border-sidebar-border hover:bg-muted/50 transition"
                        >
                            <td class="px-4 py-3">{{ equipo.id }}</td>
                            <td class="px-4 py-3">{{ equipo.nombre }}</td>
                            <td class="px-4 py-3">{{ equipo.descripcion }}</td>
                            <td class="px-4 py-3">{{ equipo.marca }}</td>
                            <td class="px-4 py-3">{{ equipo.modelo }}</td>
                            <td class="px-4 py-3">{{ equipo.numero_serie }}</td>
                            <td class="px-4 py-3">{{ equipo.propietario }}</td>
                        </tr>

                        <tr v-if="equipos.length === 0">
                            <td colspan="7" class="py-8 text-center text-muted-foreground">
                                No hay equipos registrados.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>