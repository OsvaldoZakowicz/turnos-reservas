<script setup lang="ts">
import { Head } from "@inertiajs/vue3";
import LandingAbout from "@/components/landing/LandingAbout.vue";
import LandingContact from "@/components/landing/LandingContact.vue";
import LandingHero from "@/components/landing/LandingHero.vue";
import LandingServices from "@/components/landing/LandingServices.vue";
import { PublicService } from "@/types";

defineProps<{
	canRegister: boolean;
	services: PublicService[];
}>();
</script>

<template>
	<!--
    vista Welcome: landing principal de la barberia
    - visitantes y clientes llegan aqui primero
  -->

	<Head title="Inicio">
		<meta
			head-key="description"
			name="description"
			content="Barbería El Caballero: cortes, afeitado y diseño de barba. Reservá tu turno online."
		/>
	</Head>

	<LandingHero />
	<LandingServices :services="services" />
	<LandingAbout />
	<LandingContact />
</template>
