<script setup lang="ts">
import { formatDuration, formatPrice } from "@/lib/format";
import type { PublicService } from "@/types";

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
				<svg
					class="h-7 w-7 text-gold"
					fill="none"
					stroke="currentColor"
					stroke-width="1.5"
					viewBox="0 0 24 24"
					aria-hidden="true"
				>
					<path
						stroke-linecap="round"
						stroke-linejoin="round"
						d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.242-4.242 3 3 0 004.242 4.242z"
					/>
				</svg>
			</div>

			<h3 class="mb-2 font-display text-2xl font-bold">{{ service.name }}</h3>
			<p
				v-if="service.description"
				class="mb-6 text-sm font-light leading-relaxed text-cream-muted"
			>
				{{ service.description }}
			</p>
		</div>

		<div>
			<div
				class="flex items-center justify-between border-t border-white/10 pt-6"
			>
				<span class="text-xs uppercase tracking-widest text-cream-muted">
					{{ formatDuration(service.duration_minutes) }}
				</span>
				<span class="font-display text-xl font-bold text-gold">
					{{ formatPrice(service.price) }}
				</span>
			</div>

			<!-- se reemplaza por un enlace cuando exista la ruta de reserva -->
			<button
				type="button"
				disabled
				class="mt-6 w-full border border-gold px-5 py-3 text-sm font-semibold uppercase tracking-wider text-gold transition-colors disabled:cursor-not-allowed disabled:opacity-50 enabled:hover:bg-gold enabled:hover:text-carbon"
			>
				Reservar
			</button>
		</div>
	</article>
</template>
