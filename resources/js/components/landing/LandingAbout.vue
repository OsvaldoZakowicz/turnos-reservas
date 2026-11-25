<script setup lang="ts">
import { shop } from '@/lib/shop';

const pillars = [
	{
		title: 'Maestría en Tijera',
		text: 'Precisión milimétrica en cada corte y diseño.',
	},
	{
		title: 'Productos Premium',
		text: 'Fórmulas botánicas exclusivas para tu piel y pelo.',
	},
];
</script>

<template>
	<section
		id="nosotros"
		class="border-t border-white/5 bg-charcoal px-6 py-24"
	>
		<div
			class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-16 lg:grid-cols-2"
		>
			<div class="space-y-6">
				<span
					class="block text-xs font-semibold tracking-widest text-gold uppercase"
				>
					Nuestra Esencia
				</span>
				<h2
					class="font-display text-3xl leading-tight font-bold sm:text-5xl"
				>
					Más que una barbería, un refugio para caballeros.
				</h2>
				<p class="leading-relaxed font-light text-cream-muted">
					Fundada bajo los principios de la vieja escuela y adaptada
					al dinamismo moderno. En
					<span class="font-medium text-cream">{{ shop.name }}</span>
					creemos que el cuidado personal no es una rutina, sino un
					ritual de distinción.
				</p>

				<div class="grid grid-cols-2 gap-6 pt-4">
					<div
						v-for="pillar in pillars"
						:key="pillar.title"
						class="border-l-2 border-gold pl-4"
					>
						<h4 class="mb-1 font-display text-lg font-bold">
							{{ pillar.title }}
						</h4>
						<p class="text-xs text-cream-muted">
							{{ pillar.text }}
						</p>
					</div>
				</div>
			</div>

			<div
				class="relative flex flex-col items-center justify-center border border-white/10 bg-card-dark p-10 text-center"
			>
				<div
					class="pointer-events-none absolute inset-0 bg-linear-to-tr from-gold/5 to-transparent"
				></div>
				<svg
					class="mb-6 h-32 w-32 text-gold"
					viewBox="0 0 24 24"
					fill="none"
					stroke="currentColor"
					stroke-width="1"
					stroke-linecap="round"
					stroke-linejoin="round"
					aria-hidden="true"
				>
					<path
						d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"
					/>
				</svg>
				<h3 class="mb-2 font-display text-2xl font-bold">
					Atmósfera Clásica
				</h3>
				<p class="max-w-sm text-sm text-cream-muted">
					Música selecta, buen ambiente y la atención que todo hombre
					merece mientras cuida su imagen.
				</p>
			</div>
		</div>
	</section>
</template>
