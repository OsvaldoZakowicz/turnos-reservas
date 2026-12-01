<script setup lang="ts">
import { Head, Link, router, useForm } from "@inertiajs/vue3";
import { computed } from "vue";
import BookingController from "@/actions/App/Http/Controllers/BookingController";

interface Slot {
	start: string;
	label: string;
}

interface BookingService {
	id: number;
	name: string;
	price: number | string;
	duration_minutes: number;
}

const props = defineProps<{
	service: BookingService;
	date: string;
	slots: Slot[];
}>();

const form = useForm({
	start_time: "",
	notes: "",
});

// fecha local del navegador en formato aaaa-mm-dd
const today = new Date().toLocaleDateString("en-CA");

const prettyDate = computed(() =>
	new Date(`${props.date}T00:00:00`).toLocaleDateString("es-AR", {
		weekday: "long",
		day: "numeric",
		month: "long",
	}),
);

const prettyPrice = computed(() =>
	new Intl.NumberFormat("es-AR", {
		style: "currency",
		currency: "ARS",
		maximumFractionDigits: 0,
	}).format(Number(props.service.price)),
);

function changeDate(event: Event): void {
	const value = (event.target as HTMLInputElement).value;

	if (!value) {
		return;
	}

	// al cambiar de dia se pierde el horario elegido
	form.reset("start_time");
	form.clearErrors();

	router.get(
		BookingController.create.url(props.service.id),
		{ date: value },
		{ preserveState: true, preserveScroll: true, only: ["date", "slots"] },
	);
}

function submit(): void {
	form.post(BookingController.store.url(props.service.id), {
		preserveScroll: true,
	});
}
</script>

<template>
	<Head :title="`Reservar ${service.name}`" />

	<div class="mx-auto max-w-3xl px-6 pt-32 pb-20">
		<Link href="/" class="text-sm text-gold hover:underline">
			← Volver al inicio
		</Link>

		<header class="mt-6 border-b border-cream/10 pb-6">
			<h1 class="text-3xl font-bold tracking-wide">
				Reservar {{ service.name }}
			</h1>
			<p class="mt-2 text-cream/70">
				{{ service.duration_minutes }} minutos ·
				<span class="text-gold">{{ prettyPrice }}</span>
			</p>
		</header>

		<section class="mt-8">
			<label for="date" class="block text-sm text-cream/70">
				Elegí el día
			</label>
			<input
				id="date"
				type="date"
				:value="date"
				:min="today"
				class="mt-2 rounded border border-cream/20 bg-transparent px-4 py-2 text-cream focus:border-gold focus:outline-none"
				@change="changeDate"
			/>
			<p class="mt-2 text-sm text-cream/60 capitalize">
				{{ prettyDate }}
			</p>
		</section>

		<form class="mt-8" @submit.prevent="submit">
			<h2 class="text-lg font-semibold">Horarios disponibles</h2>

			<p v-if="slots.length === 0" class="mt-4 text-cream/60">
				No quedan horarios libres para este día. Probá con otra fecha.
			</p>

			<div
				v-else
				class="mt-4 grid grid-cols-3 gap-3 sm:grid-cols-4"
				role="radiogroup"
				aria-label="Horarios disponibles"
			>
				<button
					v-for="slot in slots"
					:key="slot.start"
					type="button"
					role="radio"
					:aria-checked="form.start_time === slot.start"
					class="rounded border px-3 py-2 text-sm transition-colors"
					:class="
						form.start_time === slot.start
							? 'border-gold bg-gold font-semibold text-carbon'
							: 'border-cream/20 hover:border-gold hover:text-gold'
					"
					@click="form.start_time = slot.start"
				>
					{{ slot.label }}
				</button>
			</div>

			<p v-if="form.errors.start_time" class="mt-3 text-sm text-red-400">
				{{ form.errors.start_time }}
			</p>

			<div class="mt-8">
				<label for="notes" class="block text-sm text-cream/70">
					Notas para el barbero (opcional)
				</label>
				<textarea
					id="notes"
					v-model="form.notes"
					rows="3"
					maxlength="500"
					class="mt-2 w-full rounded border border-cream/20 bg-transparent px-4 py-2 text-cream focus:border-gold focus:outline-none"
				/>
				<p v-if="form.errors.notes" class="mt-2 text-sm text-red-400">
					{{ form.errors.notes }}
				</p>
			</div>

			<button
				type="submit"
				:disabled="!form.start_time || form.processing"
				class="mt-8 w-full rounded bg-gold px-6 py-3 font-semibold tracking-wide text-carbon transition-opacity hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-40"
			>
				Confirmar reserva
			</button>
		</form>
	</div>
</template>
