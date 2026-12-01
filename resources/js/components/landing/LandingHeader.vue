<script setup lang="ts">
import { ref } from 'vue';
import LandingAuthNav from '@/components/landing/LandingAuthNav.vue';
import { shop } from '@/lib/shop';

defineProps<{
	canRegister: boolean;
}>();

const links = [
	{ href: '#inicio', label: 'Inicio' },
	{ href: '#servicios', label: 'Servicios' },
	{ href: '#nosotros', label: 'Nosotros' },
	{ href: '#contacto', label: 'Contacto' },
];

const cta =
	'bg-gold px-5 py-2.5 text-center text-sm font-semibold uppercase tracking-wider text-carbon shadow-lg shadow-gold/10 transition-all duration-300 hover:bg-gold-light';

const menuOpen = ref(false);
</script>

<template>
	<header
		class="fixed top-0 left-0 z-50 w-full border-b border-white/10 bg-carbon/90 backdrop-blur-md"
	>
		<div
			class="mx-auto flex h-20 max-w-7xl items-center justify-between px-6"
		>
			<a href="#inicio" class="group flex items-center gap-3">
				<div
					class="flex h-10 w-10 items-center justify-center rounded-full border border-gold bg-charcoal transition-colors duration-300 group-hover:bg-gold"
				>
					<svg
						class="h-5 w-5 text-gold transition-colors duration-300 group-hover:text-carbon"
						fill="currentColor"
						viewBox="0 0 24 24"
					>
						<path
							d="M19.31 4.48L17.5 2.67c-.39-.39-1.02-.39-1.41 0L14 4.34l3.66 3.66 1.65-1.65c.39-.39.39-1.02 0-1.87zM12.5 5.84L4 14.34V18h3.66l8.5-8.5-3.66-3.66z"
						/>
					</svg>
				</div>
				<div>
					<span
						class="block font-display text-xl font-bold tracking-wider text-cream uppercase"
					>
						{{ shop.name }}
					</span>
					<span
						class="block text-[10px] tracking-widest text-gold uppercase"
					>
						{{ shop.tagline }}
					</span>
				</div>
			</a>

			<nav
				class="hidden items-center gap-8 text-sm font-medium tracking-wide md:flex"
			>
				<a
					v-for="link in links"
					:key="link.href"
					:href="link.href"
					class="text-cream-muted transition-colors hover:text-gold"
				>
					{{ link.label }}
				</a>
			</nav>

			<div class="hidden items-center gap-4 md:flex">
				<LandingAuthNav :can-register="canRegister" />
				<a href="#servicios" :class="cta">Reservar turno</a>
			</div>

			<button
				type="button"
				class="p-2 text-cream focus:outline-none md:hidden"
				aria-label="Abrir menú"
				:aria-expanded="menuOpen"
				aria-controls="mobile-menu"
				@click="menuOpen = !menuOpen"
			>
				<svg
					class="h-7 w-7"
					fill="none"
					stroke="currentColor"
					viewBox="0 0 24 24"
				>
					<path
						stroke-linecap="round"
						stroke-linejoin="round"
						stroke-width="1.5"
						d="M4 6h16M4 12h16M4 18h16"
					/>
				</svg>
			</button>
		</div>

		<div
			v-if="menuOpen"
			id="mobile-menu"
			class="space-y-4 border-b border-white/10 bg-charcoal px-6 py-6 md:hidden"
		>
			<a
				v-for="link in links"
				:key="link.href"
				:href="link.href"
				class="block font-medium text-cream-muted transition-colors hover:text-gold"
				@click="menuOpen = false"
			>
				{{ link.label }}
			</a>

			<LandingAuthNav :can-register="canRegister" />

			<a
				href="#servicios"
				:class="[cta, 'block w-full']"
				@click="menuOpen = false"
			>
				Reservar turno
			</a>
		</div>
	</header>
</template>
