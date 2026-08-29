<div
    x-data="{
        show: false,
        message: '',
        type: 'success',
        duration: 4000,
        progress: 100,
        timer: null,
        interval: null,
        showToast(detail) {
            this.message = detail.message ?? '';
            this.type = detail.type ?? 'success';
            this.duration = detail.duration ?? 4000;
            clearTimeout(this.timer);
            clearInterval(this.interval);
            this.progress = 100;
            this.show = true;

            const tick = 50;
            const step = 100 / (this.duration / tick);
            this.interval = setInterval(() => {
                this.progress = Math.max(0, this.progress - step);
            }, tick);

            this.timer = setTimeout(() => {
                this.show = false;
                clearInterval(this.interval);
            }, this.duration);
        }
    }"
    x-on:notify.window="showToast($event.detail)"
    x-show="show"
    x-cloak
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 -translate-y-3"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 -translate-y-3"
    class="fixed top-4 right-4 z-[100] w-full max-w-sm"
    style="display: none;"
>
    <div class="rounded-2xl shadow-xl border overflow-hidden bg-white"
        :class="{
            'border-emerald-200': type === 'success',
            'border-red-200': type === 'error',
            'border-amber-200': type === 'warning',
            'border-blue-200': type === 'info',
        }">
        <div class="p-4 flex items-start gap-3">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
                :class="{
                    'bg-emerald-50 text-emerald-600': type === 'success',
                    'bg-red-50 text-red-600': type === 'error',
                    'bg-amber-50 text-amber-600': type === 'warning',
                    'bg-blue-50 text-blue-600': type === 'info',
                }">
                <span class="material-symbols-outlined text-lg"
                    x-text="type === 'success' ? 'check_circle' : (type === 'error' ? 'error' : (type === 'warning' ? 'warning' : 'info'))"></span>
            </div>
            <p class="text-sm font-medium text-slate-800 flex-1 pt-1" x-text="message"></p>
            <button @click="show = false; clearInterval(interval)" class="text-slate-400 hover:text-slate-600">
                <span class="material-symbols-outlined text-lg">close</span>
            </button>
        </div>
        <div class="h-1 bg-slate-100">
            <div class="h-1 transition-all ease-linear"
                style="transition-duration: 50ms;"
                :class="{
                    'bg-emerald-500': type === 'success',
                    'bg-red-500': type === 'error',
                    'bg-amber-500': type === 'warning',
                    'bg-blue-500': type === 'info',
                }"
                :style="`width: ${progress}%`"></div>
        </div>
    </div>
</div>