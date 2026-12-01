<script setup lang="ts">
import { shop } from '@/lib/shop';

const items = [
	{
		title: 'Ubicación',
		lines: [shop.address],
		paths: [
			'M15 10.5a3 3 0 11-6 0 3 3 0 016 0z',
			'M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25s-7.5-4.108-7.5-11.25a7.5 7.5 0 0115 0z',
		],
	},
	{
		title: 'Horarios',
		lines: shop.hours,
		paths: ['M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
	},
	{
		title: 'Teléfono / WhatsApp',
		lines: [shop.phone],
		paths: [
			'M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z',
		],
	},
];

const steps = [
	{
		title: 'Elige tu servicio',
		text: 'Revisa la lista con la duración y el precio de cada uno.',
	},
	{
		title: 'Inicia sesión o crea tu cuenta',
		text: 'La necesitas para confirmar y consultar tus reservas.',
	},
	{
		title: 'Elige un horario libre',
		text: 'Te mostramos solo los turnos disponibles para ese servicio.',
	},
];
</script>

<template>
	<section
		id="contacto"
		class="border-t border-white/5 bg-charcoal px-6 py-24"
	>
		<div class="mx-auto grid max-w-7xl grid-cols-1 gap-12 lg:grid-cols-12">
			<div class="space-y-8 lg:col-span-5">
				<div class="space-y-4">
					<span
						class="block text-xs font-semibold tracking-widest text-gold uppercase"
					>
						Reserva y Visita
					</span>
					<h2 class="font-display text-3xl font-bold sm:text-5xl">
						Reserva tu momento de distinción
					</h2>
					<p class="font-light text-cream-muted">
						Visítanos en nuestro local o reserva tu turno online. Te
						recomendamos agendar con anticipación.
					</p>
				</div>

				<div class="space-y-6 border-t border-white/10 pt-4">
					<div
						v-for="item in items"
						:key="item.title"
						class="flex items-start gap-4"
					>
						<div
							class="flex h-10 w-10 shrink-0 items-center justify-center border border-white/10 bg-carbon text-gold"
						>
							<svg
								class="h-5 w-5"
								fill="none"
								stroke="currentColor"
								stroke-width="1.5"
								viewBox="0 0 24 24"
								aria-hidden="true"
							>
								<path
									v-for="path in item.paths"
									:key="path"
									stroke-linecap="round"
									stroke-linejoin="round"
									:d="path"
								/>
							</svg>
						</div>
						<div>
							<h4 class="font-display font-bold">
								{{ item.title }}
							</h4>
							<p
								v-for="line in item.lines"
								:key="line"
								class="text-sm text-cream-muted"
							>
								{{ line }}
							</p>
						</div>
					</div>
				</div>
			</div>

			<div
				class="relative border border-white/10 bg-card-dark p-8 sm:p-10 lg:col-span-7"
			>
				<h3 class="mb-8 font-display text-2xl font-bold">
					Cómo reservar
				</h3>

				<ol class="space-y-6">
					<li
						v-for="(step, index) in steps"
						:key="step.title"
						class="flex items-start gap-4"
					>
						<span
							class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-gold font-display text-sm font-bold text-gold"
						>
							{{ index + 1 }}
						</span>
						<div>
							<h4 class="font-medium">{{ step.title }}</h4>
							<p class="text-sm text-cream-muted">
								{{ step.text }}
							</p>
						</div>
					</li>
				</ol>

				<a
					href="#servicios"
					class="mt-10 block bg-gold py-4 text-center text-sm font-semibold tracking-wider text-carbon uppercase shadow-xl shadow-gold/10 transition-all duration-300 hover:bg-gold-light"
				>
					Elegir un servicio
				</a>
			</div>
		</div>
	</section>
</template>
