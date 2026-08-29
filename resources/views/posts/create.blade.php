<x-layout title="پست جدید">
    <div class="w-full max-w-md mx-auto mt-10 mb-24 px-4">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 sm:p-8">
            <div class="mb-8 flex items-center gap-3">
                <x-back-button :href="route('home')" label="بازگشت به صفحه اصلی" />
                <h2 class="text-2xl font-bold text-gray-900">پست جدید</h2>
            </div>

            <form
                method="POST"
                action="{{ route('posts.store') }}"
                enctype="multipart/form-data"
                class="space-y-4"
                x-data="{
    items: [],
    maxSizeMB: 20,
    maxItems: 10,
    errors: [],

    addFiles(fileList) {
        this.errors = [];
        const maxBytes = this.maxSizeMB * 1024 * 1024;

        Array.from(fileList).forEach(file => {
            if (this.items.length >= this.maxItems) {
                this.errors.push(`حداکثر ${this.maxItems} فایل مجاز است.`);
                return;
            }
            if (file.size > maxBytes) {
                this.errors.push(`فایل «${file.name}» بیشتر از ${this.maxSizeMB} مگابایت است و اضافه نشد.`);
                return;
            }
            this.items.push({
                file: file,
                url: URL.createObjectURL(file),
                isVideo: file.type.startsWith('video/'),
                name: file.name,
            });
        });

        this.syncInput();
    },

        removeItem(index) {
            URL.revokeObjectURL(this.items[index].url);
            this.items.splice(index, 1);
            this.syncInput();
        },

        moveItem(index, direction) {
            const target = index + direction;
            if (target < 0 || target >= this.items.length) return;
            [this.items[index], this.items[target]] = [this.items[target], this.items[index]];
            this.syncInput();
        },

        syncInput() {
            const dataTransfer = new DataTransfer();
            this.items.forEach(item => dataTransfer.items.add(item.file));
            this.$refs.mediaInput.files = dataTransfer.files;
        },
    }">
                @csrf

                <x-inputs.text-area
                    id="body"
                    name="body"
                    label="متن پست (اختیاری)"
                    value="{{ old('body') }}"
                    placeholder="چی می‌خوای بگی؟" />

                <div>
                    <label class="block text-gray-700 mb-1">عکس یا ویدیو (اختیاری، چندتایی)</label>

                    <label
                        for="media"
                        class="flex items-center justify-center w-full px-4 py-6 border-2 border-dashed rounded-xl text-gray-400 hover:border-blue-400 hover:text-blue-500 cursor-pointer transition-colors">
                        <i class="fas fa-cloud-upload-alt text-2xl ml-2"></i>
                        انتخاب فایل‌ها
                    </label>

                    <input
                        id="media"
                        type="file"
                        name="media[]"
                        multiple
                        accept="image/*,video/*"
                        class="hidden"
                        x-ref="mediaInput"
                        @change="addFiles($event.target.files)" />

                    <p class="text-xs text-gray-400 mt-1">
                        <i class="fas fa-info-circle text-gray-400 text-sm mt-1 block" title="برای تغییر ترتیب، از دکمه‌های بالا و پایین استفاده کنید."></i>
                        حداکثر حجم هر فایل: <span x-text="maxSizeMB"></span> مگابایت <br> فرمت‌های مجاز: jpg, png, gif, mp4, mov, avi<br>
                        تعداد آیتم های مجاز: <span x-text="maxItems"></span>
                    </p>

                    <template x-for="err in errors" :key="err">
                        <p class="text-red-500 text-sm mt-1" x-text="err"></p>
                    </template>

                    @error('media')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    @error('media.*')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div
                    x-show="items.length > 0"
                    class="grid grid-cols-3 gap-2">
                    <template x-for="(item, index) in items" :key="item.url">
                        <div class="relative aspect-square rounded-lg overflow-hidden border">
                            <span
                                class="absolute top-1 right-1 bg-black/60 text-white text-xs px-1.5 py-0.5 rounded-full z-10"
                                x-text="index + 1"></span>

                            <img x-show="!item.isVideo" :src="item.url" class="w-full h-full object-cover">
                            <video x-show="item.isVideo" :src="item.url" class="w-full h-full object-cover" muted></video>

                            <div class="absolute bottom-1 left-1 flex gap-1 z-10">
                                <button
                                    type="button"
                                    @click="moveItem(index, -1)"
                                    class="bg-black/60 text-white w-6 h-6 rounded-full text-xs">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                                <button
                                    type="button"
                                    @click="moveItem(index, 1)"
                                    class="bg-black/60 text-white w-6 h-6 rounded-full text-xs">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <button
                                    type="button"
                                    @click="removeItem(index)"
                                    class="bg-red-600 text-white w-6 h-6 rounded-full text-xs">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                <button
                    type="submit"
                    class="w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-3 rounded-xl transition-colors inline-flex items-center justify-center gap-2">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>انتشار پست</span>
                </button>
            </form>
        </div>
    </div>
</x-layout>