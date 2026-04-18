@props(['sliders', 'simple' => false])

<div x-data="{
    activeSlide: 0,
    slides: {{ Js::from($sliders) }},
    init() {
        if (this.slides.length > 1) {
            setInterval(() => {
                this.activeSlide = (this.activeSlide + 1) % this.slides.length;
            }, 5000);
        }
    }
}" class="relative bg-gray-900 overflow-hidden h-[600px]">

    {{-- Slides --}}
    <template x-for="(slide, index) in slides" :key="index">
        <div x-show="activeSlide === index" x-transition:enter="transition ease-out duration-1000"
            x-transition:enter-start="opacity-0 transform scale-105"
            x-transition:enter-end="opacity-100 transform scale-100"
            x-transition:leave="transition ease-in duration-1000"
            x-transition:leave-start="opacity-100 transform scale-100" x-transition:leave-end="opacity-0"
            class="absolute inset-0 w-full h-full flex items-center justify-center">

            {{-- Background Image --}}
            <div class="absolute inset-0 z-0">
                <img :src="slide.img" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black bg-opacity-50"></div>
            </div>

            {{-- Content --}}
            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h3 class="text-4xl tracking-tight font-extrabold text-white sm:text-5xl md:text-6xl drop-shadow-lg">
                    <span class="block" x-text="slide.title"></span>
                </h3>

                @if(!$simple)
                    <p class="mt-4 max-w-lg mx-auto text-xl text-gray-200 sm:max-w-3xl drop-shadow-md" x-text="slide.desc">
                    </p>

                    <div class="mt-8 max-w-sm mx-auto sm:max-w-none sm:flex sm:justify-center" x-show="slide.btnText">
                        <div class="space-y-4 sm:space-y-0 sm:mx-auto sm:inline-grid sm:grid-cols-1 sm:gap-5">
                            <a :href="slide.btnLink"
                                class="flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-blue-700 bg-white hover:bg-blue-50 md:py-4 md:text-lg md:px-10 transition shadow-lg">
                                <span x-text="slide.btnText"></span>
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </template>

    @if(!$simple)
        {{-- Navigation Dots --}}
        <div class="absolute bottom-5 left-0 right-0 flex justify-center space-x-3 z-20">
            <template x-for="(slide, index) in slides" :key="index">
                <button @click="activeSlide = index"
                    :class="{'bg-blue-500 w-10': activeSlide === index, 'bg-white bg-opacity-50 w-3 hover:bg-white hover:bg-opacity-100': activeSlide !== index}"
                    class="h-3 rounded-full transition-all duration-300 shadow-sm"></button>
            </template>
        </div>

        {{-- Arrow Buttons --}}
        <div class="absolute inset-y-0 left-0 flex items-center z-20">
            <button @click="activeSlide = activeSlide === 0 ? slides.length - 1 : activeSlide - 1"
                class="ml-4 bg-black bg-opacity-30 hover:bg-opacity-50 text-white p-2 rounded-full transition focus:outline-none hidden md:block">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>
        </div>
        <div class="absolute inset-y-0 right-0 flex items-center z-20">
            <button @click="activeSlide = (activeSlide + 1) % slides.length"
                class="mr-4 bg-black bg-opacity-30 hover:bg-opacity-50 text-white p-2 rounded-full transition focus:outline-none hidden md:block">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>
        </div>
    @endif

</div>