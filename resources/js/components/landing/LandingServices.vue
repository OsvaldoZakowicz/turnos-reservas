<script setup lang="ts">
import ServiceCard from '@/components/landing/ServiceCard.vue';
import type { PublicService } from '@/types';

defineProps<{
	services: PublicService[];
}>();
</script>

<template>
	<section
		id="servicios"
		class="border-t border-white/5 bg-carbon px-6 py-24"
	>
		<div class="mx-auto max-w-7xl">
			<div class="mx-auto mb-16 max-w-2xl space-y-4 text-center">
				<span
					class="block text-xs font-semibold tracking-widest text-gold uppercase"
				>
					Nuestros Servicios
				</span>
				<h2 class="font-display text-3xl font-bold sm:text-5xl">
					Diseñado para el hombre actual
				</h2>
				<p class="font-light text-cream-muted">
					Cada servicio incluye asesoría de imagen personalizada,
					lavado con productos orgánicos y estilizado final.
				</p>
			</div>

			<p
				v-if="services.length === 0"
				class="text-center text-cream-muted"
			>
				Por ahora no hay servicios disponibles.
			</p>

			<div
				v-else
				class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3"
			>
				<ServiceCard
					v-for="service in services"
					:key="service.id"
					:service="service"
				/>
			</div>
		</div>
	</section>
</template>
