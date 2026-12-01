<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import BookingController from '@/actions/App/Http/Controllers/BookingController';
import { Scissors } from '@lucide/vue';
import { formatDuration, formatPrice } from '@/lib/format';
import type { PublicService } from '@/types';

defineProps<{
	service: PublicService;
}>();
</script>

<template>
	<article
		class="group flex flex-col justify-between border border-white/10 bg-card-dark p-8 transition-all duration-300 hover:border-gold/50"
	>
		<div>
			<div
				class="mb-6 flex h-14 w-14 items-center justify-center border border-white/10 bg-carbon transition-colors group-hover:border-gold group-hover:bg-gold/10"
			>
				<Scissors />
			</div>

			<h3 class="mb-2 font-display text-2xl font-bold">
				{{ service.name }}
			</h3>
			<p
				v-if="service.description"
				class="mb-6 text-sm leading-relaxed font-light text-cream-muted"
			>
				{{ service.description }}
			</p>
		</div>

		<div>
			<div
				class="flex items-center justify-between border-t border-white/10 pt-6"
			>
				<span
					class="text-xs tracking-widest text-cream-muted uppercase"
				>
					{{ formatDuration(service.duration_minutes) }}
				</span>
				<span class="font-display text-xl font-bold text-gold">
					{{ formatPrice(service.price) }}
				</span>
			</div>

			<!-- enlace a la pantalla de reserva de este servicio -->
			<Link
				:href="BookingController.create(service.id)"
				class="mt-6 block w-full border border-gold px-5 py-3 text-center text-sm font-semibold tracking-wider text-gold uppercase transition-colors hover:bg-gold hover:text-carbon focus-visible:bg-gold focus-visible:text-carbon focus-visible:outline-none"
			>
				Reservar
			</Link>
		</div>
	</article>
</template>
