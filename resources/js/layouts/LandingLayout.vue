<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import LandingFooter from '@/components/landing/LandingFooter.vue';
import LandingHeader from '@/components/landing/LandingHeader.vue';
import LandingToaster from '@/components/landing/LandingToaster.vue';

const page = usePage();

// solo Welcome recibe esta prop, en el resto de las paginas queda en false
// la necesito aqui para enviarla a LandingHeader
const canRegister = computed(() => Boolean(page.props.canRegister));
</script>

<template>
	<!--
    LandingLayout aporta todo lo que se repite en las paginas publicas
    y en las vistas del cliente: fondos, tipografias, header, footer, ...
  -->

	<div
		class="flex min-h-screen flex-col bg-carbon font-landing text-cream selection:bg-gold selection:text-carbon"
	>
		<LandingHeader :can-register="canRegister" />

		<main class="flex-1">
			<!-- slot donde se anidan vistas -->
			<slot />
		</main>

		<LandingFooter />

		<!-- avisos flash del servidor, los dibuja vue-sonner -->
		<LandingToaster />
	</div>
</template>
