<template>
	<section
		id="inicio"
		class="relative flex min-h-screen items-center overflow-hidden bg-linear-to-b from-carbon via-charcoal to-carbon px-6 pt-24 pb-16"
	>
		<div
			class="pointer-events-none absolute inset-0 opacity-5"
			aria-hidden="true"
		>
			<svg
				class="h-full w-full"
				xmlns="http://www.w3.org/2000/svg"
				width="100%"
				height="100%"
			>
				<defs>
					<pattern
						id="hero-grid"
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
				<rect width="100%" height="100%" fill="url(#hero-grid)" />
			</svg>
		</div>

		<div
			class="relative z-10 mx-auto grid w-full max-w-7xl grid-cols-1 items-center gap-12 lg:grid-cols-12"
		>
			<div class="space-y-8 text-left lg:col-span-7">
				<div
					class="inline-flex items-center gap-2 rounded-full border border-gold/30 bg-gold/5 px-3.5 py-1.5 text-xs font-medium tracking-widest text-gold uppercase"
				>
					<span
						class="h-1.5 w-1.5 animate-pulse rounded-full bg-gold"
					></span>
					Tradición y Estilo Contemporáneo
				</div>

				<h1
					class="font-display text-4xl leading-[1.1] font-bold tracking-tight text-cream sm:text-6xl lg:text-7xl"
				>
					El arte del buen
					<span class="font-normal text-gold italic">corte</span>
					&amp; afeitado.
				</h1>

				<p
					class="max-w-xl text-lg leading-relaxed font-light text-cream-muted sm:text-xl"
				>
					Un espacio exclusivo donde la barbería clásica artesanal se
					fusiona con las últimas tendencias de la estética moderna
					masculina.
				</p>

				<div
					class="flex flex-col items-stretch gap-4 pt-2 sm:flex-row sm:items-center"
				>
					<a
						href="#servicios"
						class="bg-gold px-8 py-4 text-center text-sm font-semibold tracking-wider text-carbon uppercase shadow-xl shadow-gold/10 transition-all duration-300 hover:bg-gold-light"
					>
						Reservar turno
					</a>
					<a
						href="#contacto"
						class="border border-white/20 px-8 py-4 text-center text-sm font-medium tracking-wider text-cream uppercase transition-all duration-300 hover:border-gold hover:text-gold"
					>
						Cómo reservar
					</a>
				</div>
			</div>

			<div class="flex justify-center lg:col-span-5">
				<div
					class="group relative flex aspect-square w-full max-w-md flex-col justify-between border border-white/10 bg-card-dark p-8 shadow-2xl"
				>
					<div
						class="absolute -top-3 -right-3 flex h-12 w-12 items-center justify-center bg-gold font-display text-lg font-bold text-carbon shadow-lg"
					>
						EST
					</div>

					<div class="my-auto flex justify-center">
						<svg
							class="h-48 w-48 text-gold drop-shadow-[0_10px_15px_rgba(212,175,55,0.15)] transition-transform duration-500 group-hover:scale-105"
							viewBox="0 0 24 24"
							fill="none"
							stroke="currentColor"
							stroke-width="1"
							stroke-linecap="round"
							stroke-linejoin="round"
							aria-hidden="true"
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
						>
							Experiencia Premium
						</span>
						<h3 class="font-display text-xl font-bold">
							Atención personalizada con bebida de cortesía
						</h3>
					</div>
				</div>
			</div>
		</div>
	</section>
</template>
