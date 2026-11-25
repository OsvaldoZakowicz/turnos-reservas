<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import LandingHeader from '@/components/landing/LandingHeader.vue';
import LandingServices from '@/components/landing/LandingServices.vue';
import LandingHero from '@/components/landing/LandingHero.vue';
import LandingAbout from '@/components/landing/LandingAbout.vue';
import LandingContact from '@/components/landing/LandingContact.vue';
import LandingFooter from '@/components/landing/LandingFooter.vue';
import { PublicService } from '@/types';

defineProps<{
	canRegister: boolean;
	services: PublicService[];
}>();
</script>

<template>
	<Head title="Inicio">
		<meta
			head-key="description"
			name="description"
			content="Barbería El Caballero: cortes, afeitado y diseño de barba. Reservá tu turno online."
		/>
	</Head>
	<div
		class="bg-carbon font-landing text-cream selection:bg-gold selection:text-carbon"
	>
		<!-- Header / Navbar -->
		<LandingHeader :can-register="canRegister" />

		<!-- Hero Section -->
		<LandingHero />

		<!-- Services Section -->
		<LandingServices :services="services" />

		<!-- About / Brand Story -->
		<LandingAbout />

		<!-- Contact & Booking Section -->
		<LandingContact />

		<!-- Footer -->
		<LandingFooter />
	</div>
</template>
