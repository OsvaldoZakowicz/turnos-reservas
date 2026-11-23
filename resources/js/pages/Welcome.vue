<script setup lang="ts">
import { Head } from "@inertiajs/vue3";
import LandingHeader from "@/components/landing/LandingHeader.vue";
import LandingServices from "@/components/landing/LandingServices.vue";
import { PublicService } from "@/types";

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
		<section
			id="inicio"
			class="relative flex min-h-screen items-center overflow-hidden bg-gradient-to-b from-carbon via-charcoal to-carbon px-6 pt-24 pb-16"
		>
			<!-- Background Decorative Elements -->
			<div class="pointer-events-none absolute inset-0 opacity-5">
				<svg
					class="h-full w-full"
					xmlns="http://www.w3.org/2000/svg"
					width="100%"
					height="100%"
				>
					<defs>
						<pattern
							id="grid"
							width="40"
							height="40"
							patternUnits="userSpaceOnUse"
						>
							<path
								d="M 40 0 L 0 0 0 40"
								fill="none"
								stroke="#f4f1ea"
								stroke-width="1"
							/>
						</pattern>
					</defs>
					<rect width="100%" height="100%" fill="url(#grid)" />
				</svg>
			</div>

			<div
				class="relative z-10 mx-auto grid w-full max-w-7xl grid-cols-1 items-center gap-12 lg:grid-cols-12"
			>
				<div class="space-y-8 text-left lg:col-span-7">
					<div
						class="inline-flex items-center gap-2 rounded-full border border-gold/30 bg-gold/5 px-3.5 py-1.5 text-xs font-medium tracking-widest text-gold uppercase"
					>
						<span class="h-1.5 w-1.5 animate-pulse rounded-full bg-gold"></span>
						Tradición y Estilo Contemporáneo
					</div>
					<h1
						class="font-display text-4xl leading-[1.1] font-bold tracking-tight text-cream sm:text-6xl lg:text-7xl"
					>
						El arte del buen
						<span class="font-normal text-gold italic">corte</span>
						& afeitado.
					</h1>
					<p
						class="max-w-xl text-lg leading-relaxed font-light text-cream-muted sm:text-xl"
					>
						Un espacio exclusivo donde la barbería clásica artesanal se fusiona
						con las últimas tendencias de la estética moderna masculina.
					</p>
					<div
						class="flex flex-col items-stretch gap-4 pt-2 sm:flex-row sm:items-center"
					>
						<a
							href="#contacto"
							class="bg-gold px-8 py-4 text-center text-sm font-semibold tracking-wider text-carbon uppercase shadow-xl shadow-gold/10 transition-all duration-300 hover:bg-gold-light"
						>
							Agendar Tu Cita
						</a>
						<a
							href="#servicios"
							class="border border-white/20 px-8 py-4 text-center text-sm font-medium tracking-wider text-cream uppercase transition-all duration-300 hover:border-gold hover:text-gold"
						>
							Ver Servicios
						</a>
					</div>
					<div
						class="grid max-w-lg grid-cols-3 gap-6 border-t border-white/10 pt-8"
					>
						<div>
							<span class="block font-serif text-2xl font-bold text-gold"
								>10+</span
							>
							<span class="text-xs tracking-wider text-cream-muted uppercase"
								>Años de oficio</span
							>
						</div>
						<div>
							<span class="block font-serif text-2xl font-bold text-gold"
								>5.0</span
							>
							<span class="text-xs tracking-wider text-cream-muted uppercase"
								>Calificación</span
							>
						</div>
						<div>
							<span class="block font-serif text-2xl font-bold text-gold"
								>100%</span
							>
							<span class="text-xs tracking-wider text-cream-muted uppercase"
								>Satisfacción</span
							>
						</div>
					</div>
				</div>

				<!-- Hero SVG Illustration / Card Showcase -->
				<div class="flex justify-center lg:col-span-5">
					<div
						class="group relative flex aspect-square w-full max-w-md flex-col justify-between border border-white/10 bg-card-dark p-8 shadow-2xl"
					>
						<div
							class="absolute -top-3 -right-3 flex h-12 w-12 items-center justify-center bg-gold font-serif text-lg font-bold text-carbon shadow-lg"
						>
							EST
						</div>
						<!-- SVG Barber Graphic -->
						<div class="my-auto flex justify-center">
							<svg
								class="h-48 w-48 text-gold drop-shadow-[0_10px_15px_rgba(212,175,55,0.15)] transition-transform duration-500 group-hover:scale-105"
								viewBox="0 0 24 24"
								fill="none"
								stroke="currentColor"
								stroke-width="1"
								stroke-linecap="round"
								stroke-linejoin="round"
							>
								<path
									d="M15 5v2m0 4v2m0 4v2M5 9h14M7 5h10a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z"
								/>
								<circle cx="12" cy="12" r="3" />
								<path d="M9 12h6" />
							</svg>
						</div>
						<div class="space-y-2 border-t border-white/10 pt-4">
							<span
								class="text-xs font-semibold tracking-widest text-gold uppercase"
								>Experiencia Premium</span
							>
							<h3 class="font-serif text-xl font-bold">
								Atención personalizada con bebida de cortesía
							</h3>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- Services Section -->
		<LandingServices :services="services" />

		<!-- About / Brand Story -->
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
						>Nuestra Esencia</span
					>
					<h2 class="font-serif text-3xl leading-tight font-bold sm:text-5xl">
						Más que una barbería, un refugio para caballeros.
					</h2>
					<p class="leading-relaxed font-light text-cream-muted">
						Fundada bajo los principios de la vieja escuela y adaptada al
						dinamismo moderno. En
						<span class="font-medium text-cream">El Caballero</span>
						creemos que el cuidado personal no es una rutina, sino un ritual de
						distinción.
					</p>
					<div class="grid grid-cols-2 gap-6 pt-4">
						<div class="border-l-2 border-gold pl-4">
							<h4 class="mb-1 font-serif text-lg font-bold">
								Maestría en Tijera
							</h4>
							<p class="text-xs text-cream-muted">
								Precisión milimétrica en cada corte y diseño.
							</p>
						</div>
						<div class="border-l-2 border-gold pl-4">
							<h4 class="mb-1 font-serif text-lg font-bold">
								Productos Premium
							</h4>
							<p class="text-xs text-cream-muted">
								Fórmulas botánicas exclusivas para tu piel y pelo.
							</p>
						</div>
					</div>
				</div>

				<!-- Visual Graphic / Placeholder -->
				<div
					class="relative flex flex-col items-center justify-center border border-white/10 bg-card-dark p-10 text-center"
				>
					<div
						class="pointer-events-none absolute inset-0 bg-gradient-to-tr from-gold/5 to-transparent"
					></div>
					<svg
						class="mb-6 h-32 w-32 text-gold"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="1"
						stroke-linecap="round"
						stroke-linejoin="round"
					>
						<path
							d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"
						/>
					</svg>
					<h3 class="mb-2 font-serif text-2xl font-bold">Atmósfera Clásica</h3>
					<p class="max-w-sm text-sm text-cream-muted">
						Música selecta, buen ambiente y la atención que todo hombre merece
						mientras cuida su imagen.
					</p>
				</div>
			</div>
		</section>

		<!-- Experience / Gallery Section -->
		<section
			id="experiencia"
			class="border-t border-white/5 bg-carbon px-6 py-24 text-center"
		>
			<div class="mx-auto max-w-4xl space-y-12">
				<div class="space-y-4">
					<span
						class="block text-xs font-semibold tracking-widest text-gold uppercase"
						>Galería & Ambiente</span
					>
					<h2 class="font-serif text-3xl font-bold sm:text-5xl">
						Un vistazo a nuestro estudio
					</h2>
					<p class="font-light text-cream-muted">
						Diseñado con maderas oscuras, detalles de cuero y acabados en latón
						para ofrecerte el máximo confort.
					</p>
				</div>

				<!-- Grid of Abstract Minimalist SVG Placeholders -->
				<div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
					<div
						class="group flex aspect-[4/5] flex-col items-center justify-center border border-white/10 bg-card-dark p-6 transition-colors hover:border-gold/40"
					>
						<svg
							class="mb-4 h-16 w-16 text-gold/60 transition-colors group-hover:text-gold"
							fill="none"
							stroke="currentColor"
							stroke-width="1"
							viewBox="0 0 24 24"
						>
							<path
								stroke-linecap="round"
								stroke-linejoin="round"
								d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"
							/>
						</svg>
						<span class="font-serif text-lg">Área de Cortes</span>
						<span class="mt-1 text-xs tracking-wider text-cream-muted uppercase"
							>Estación Principal</span
						>
					</div>
					<div
						class="group flex aspect-[4/5] flex-col items-center justify-center border border-white/10 bg-card-dark p-6 transition-colors hover:border-gold/40"
					>
						<svg
							class="mb-4 h-16 w-16 text-gold/60 transition-colors group-hover:text-gold"
							fill="none"
							stroke="currentColor"
							stroke-width="1"
							viewBox="0 0 24 24"
						>
							<path
								stroke-linecap="round"
								stroke-linejoin="round"
								d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
							/>
						</svg>
						<span class="font-serif text-lg">Zona de Espera</span>
						<span class="mt-1 text-xs tracking-wider text-cream-muted uppercase"
							>Lounge & Bar</span
						>
					</div>
					<div
						class="group flex aspect-[4/5] flex-col items-center justify-center border border-white/10 bg-card-dark p-6 transition-colors hover:border-gold/40"
					>
						<svg
							class="mb-4 h-16 w-16 text-gold/60 transition-colors group-hover:text-gold"
							fill="none"
							stroke="currentColor"
							stroke-width="1"
							viewBox="0 0 24 24"
						>
							<path
								stroke-linecap="round"
								stroke-linejoin="round"
								d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"
							/>
						</svg>
						<span class="font-serif text-lg">Ritual de Barba</span>
						<span class="mt-1 text-xs tracking-wider text-cream-muted uppercase"
							>Afeitado Clásico</span
						>
					</div>
				</div>
			</div>
		</section>

		<!-- Contact & Booking Section -->
		<section
			id="contacto"
			class="border-t border-white/5 bg-charcoal px-6 py-24"
		>
			<div class="mx-auto grid max-w-7xl grid-cols-1 gap-12 lg:grid-cols-12">
				<!-- Info Column -->
				<div class="space-y-8 lg:col-span-5">
					<div class="space-y-4">
						<span
							class="block text-xs font-semibold tracking-widest text-gold uppercase"
							>Reserva y Visita</span
						>
						<h2 class="font-serif text-3xl font-bold sm:text-5xl">
							Reserva tu momento de distinción
						</h2>
						<p class="font-light text-cream-muted">
							Contáctanos directamente o visítanos en nuestro local. Te
							recomendamos agendar con anticipación.
						</p>
					</div>

					<div class="space-y-6 border-t border-white/10 pt-4">
						<div class="flex items-start gap-4">
							<div
								class="flex h-10 w-10 shrink-0 items-center justify-center border border-white/10 bg-carbon text-gold"
							>
								<svg
									class="h-5 w-5"
									fill="none"
									stroke="currentColor"
									stroke-width="1.5"
									viewBox="0 0 24 24"
								>
									<path
										stroke-linecap="round"
										stroke-linejoin="round"
										d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"
									/>
									<path
										stroke-linecap="round"
										stroke-linejoin="round"
										d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25s-7.5-4.108-7.5-11.25a7.5 7.5 0 0115 0z"
									/>
								</svg>
							</div>
							<div>
								<h4 class="font-serif font-bold">Ubicación</h4>
								<p class="text-sm text-cream-muted">
									Av. Principal 456, Esquina Tradición, Ciudad
								</p>
							</div>
						</div>

						<div class="flex items-start gap-4">
							<div
								class="flex h-10 w-10 shrink-0 items-center justify-center border border-white/10 bg-carbon text-gold"
							>
								<svg
									class="h-5 w-5"
									fill="none"
									stroke="currentColor"
									stroke-width="1.5"
									viewBox="0 0 24 24"
								>
									<path
										stroke-linecap="round"
										stroke-linejoin="round"
										d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"
									/>
								</svg>
							</div>
							<div>
								<h4 class="font-serif font-bold">Horarios</h4>
								<p class="text-sm text-cream-muted">
									Martes a Sábado: 10:00 AM - 8:00 PM
								</p>
								<p class="text-sm text-cream-muted">
									Domingos y Lunes: Cerrado
								</p>
							</div>
						</div>

						<div class="flex items-start gap-4">
							<div
								class="flex h-10 w-10 shrink-0 items-center justify-center border border-white/10 bg-carbon text-gold"
							>
								<svg
									class="h-5 w-5"
									fill="none"
									stroke="currentColor"
									stroke-width="1.5"
									viewBox="0 0 24 24"
								>
									<path
										stroke-linecap="round"
										stroke-linejoin="round"
										d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"
									/>
								</svg>
							</div>
							<div>
								<h4 class="font-serif font-bold">Teléfono / WhatsApp</h4>
								<p class="text-sm text-cream-muted">+34 912 345 678</p>
							</div>
						</div>
					</div>
				</div>

				<!-- Form Column -->
				<div
					class="relative border border-white/10 bg-card-dark p-8 sm:p-10 lg:col-span-7"
				>
					<form
						id="booking-form"
						class="space-y-6"
						onsubmit="handleBooking(event)"
					>
						<h3 class="mb-6 font-serif text-2xl font-bold">
							Formulario de Reserva
						</h3>

						<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
							<div class="space-y-2">
								<label
									class="block text-xs font-medium tracking-widest text-cream-muted uppercase"
									>Nombre Completo</label
								>
								<input
									type="text"
									required
									placeholder="Ej. Carlos Mendoza"
									class="w-full border border-white/10 bg-carbon px-4 py-3 text-sm text-cream placeholder-white/20 transition-colors focus:border-gold focus:outline-none"
								/>
							</div>
							<div class="space-y-2">
								<label
									class="block text-xs font-medium tracking-widest text-cream-muted uppercase"
									>Teléfono</label
								>
								<input
									type="tel"
									required
									placeholder="Ej. +34 600 000 000"
									class="w-full border border-white/10 bg-carbon px-4 py-3 text-sm text-cream placeholder-white/20 transition-colors focus:border-gold focus:outline-none"
								/>
							</div>
						</div>

						<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
							<div class="space-y-2">
								<label
									class="block text-xs font-medium tracking-widest text-cream-muted uppercase"
									>Servicio</label
								>
								<select
									class="w-full border border-white/10 bg-carbon px-4 py-3 text-sm text-cream transition-colors focus:border-gold focus:outline-none"
								>
									<option class="bg-carbon">
										Corte Clásico o Moderno ($25)
									</option>
									<option class="bg-carbon">Afeitado Tradicional ($20)</option>
									<option class="bg-carbon">Combo Caballero ($40)</option>
									<option class="bg-carbon">Diseño de Barba ($18)</option>
									<option class="bg-carbon">Tratamiento Capilar ($22)</option>
									<option class="bg-carbon">
										Coloración & Camuflaje ($30)
									</option>
								</select>
							</div>
							<div class="space-y-2">
								<label
									class="block text-xs font-medium tracking-widest text-cream-muted uppercase"
									>Fecha Preferida</label
								>
								<input
									type="date"
									required
									class="w-full border border-white/10 bg-carbon px-4 py-3 text-sm text-cream transition-colors focus:border-gold focus:outline-none"
								/>
							</div>
						</div>

						<div class="space-y-2">
							<label
								class="block text-xs font-medium tracking-widest text-cream-muted uppercase"
								>Notas Adicionales (Opcional)</label
							>
							<textarea
								rows="3"
								placeholder="Alguna preferencia de barbero o detalle especial..."
								class="w-full border border-white/10 bg-carbon px-4 py-3 text-sm text-cream placeholder-white/20 transition-colors focus:border-gold focus:outline-none"
							></textarea>
						</div>

						<button
							type="submit"
							class="w-full bg-gold py-4 text-sm font-semibold tracking-wider text-carbon uppercase shadow-xl shadow-gold/10 transition-all duration-300 hover:bg-gold-light"
						>
							Confirmar Reserva
						</button>

						<!-- Success Message Box (Replaces alert) -->
						<div
							id="success-msg"
							class="mt-4 hidden border border-gold bg-gold/10 p-4 text-center text-sm font-medium text-gold"
						>
							¡Gracias! Tu solicitud de reserva ha sido recibida con éxito. Nos
							pondremos en contacto contigo para confirmar la hora.
						</div>
					</form>
				</div>
			</div>
		</section>

		<!-- Footer -->
		<footer class="border-t border-white/10 bg-carbon px-6 py-12 text-center">
			<div
				class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-6 md:flex-row"
			>
				<div class="flex items-center gap-3">
					<div
						class="flex h-8 w-8 items-center justify-center rounded-full border border-gold bg-charcoal font-serif text-sm font-bold text-gold"
					>
						C
					</div>
					<span class="font-serif text-lg font-bold tracking-wider text-cream"
						>EL CABALLERO</span
					>
				</div>
				<p class="text-xs text-cream-muted">
					&copy; 2026 Barbería El Caballero. Todos los derechos reservados.
				</p>
				<div class="flex items-center gap-4 text-sm text-cream-muted">
					<a href="#" class="transition-colors hover:text-gold">Instagram</a>
					<a href="#" class="transition-colors hover:text-gold">Facebook</a>
					<a href="#" class="transition-colors hover:text-gold">TripAdvisor</a>
				</div>
			</div>
		</footer>
	</div>
</template>
