<script setup lang="ts">
import { Toaster as Sonner } from 'vue-sonner';
import {
	CircleCheckIcon,
	InfoIcon,
	Loader2Icon,
	OctagonXIcon,
	TriangleAlertIcon,
	XIcon,
} from '@lucide/vue';
import 'vue-sonner/style.css';
</script>
<template>
	<Sonner
		theme="dark"
		position="bottom-right"
		:style="{
			// variables de sonner mapeadas a los tokens de la landing
			'--normal-bg': 'var(--color-card-dark)',
			'--normal-text': 'var(--color-cream)',
			'--normal-border': 'rgb(255 255 255 / 0.1)',
			'--border-radius': '0px',
			fontFamily: 'var(--font-landing)',
		}"
	>
		<template #success-icon>
			<CircleCheckIcon class="size-4 text-gold" />
		</template>
		<template #info-icon>
			<InfoIcon class="size-4 text-cream-muted" />
		</template>
		<template #warning-icon>
			<TriangleAlertIcon class="size-4 text-gold-light" />
		</template>
		<template #error-icon>
			<OctagonXIcon class="size-4 text-red-400" />
		</template>
		<template #loading-icon>
			<div>
				<Loader2Icon class="size-4 animate-spin text-gold" />
			</div>
		</template>
	</Sonner>
</template>
