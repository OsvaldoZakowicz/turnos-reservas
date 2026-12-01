<script setup lang="ts">
import { shop } from '@/lib/shop';

const year = new Date().getFullYear();
</script>

<template>
	<footer class="border-t border-white/10 bg-carbon px-6 py-12 text-center">
		<div
			class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-6 md:flex-row"
		>
			<div class="flex items-center gap-3">
				<div
					class="flex h-8 w-8 items-center justify-center rounded-full border border-gold bg-charcoal font-display text-sm font-bold text-gold"
				>
					{{ shop.initial }}
				</div>
				<span
					class="font-display text-lg font-bold tracking-wider text-cream uppercase"
				>
					{{ shop.name }}
				</span>
			</div>

			<p class="text-xs text-cream-muted">
				&copy; {{ year }} Barbería {{ shop.name }}. Todos los derechos
				reservados.
			</p>

			<div class="flex items-center gap-4 text-sm text-cream-muted">
				<a
					v-for="social in shop.socials"
					:key="social.label"
					:href="social.href"
					class="transition-colors hover:text-gold"
				>
					{{ social.label }}
				</a>
			</div>
		</div>
	</footer>
</template>
