<div class="p-6">

    <!-- Filters -->
    <div class="flex gap-4 mb-6">
        <input type="text" wire:model.debounce.300ms="search" placeholder="جستجو عنوان…" class="border p-2 rounded w-1/3">
        <button wire:click="openModal" class="bg-blue-600 text-white px-4 py-2 rounded">+ یادداشت جدید</button>

    </div>
    <div class="flex gap-4 mb-6">

        <div class="flex gap-2">

            <!-- همه -->
            <button
                wire:click="$set('status', '')"
                class="px-4 py-2 rounded border
               {{ $status === '' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                همه
            </button>

            <!-- انجام شده -->
            <button
                wire:click="$set('status', 'done')"
                class="px-4 py-2 rounded border
               {{ $status === 'done' ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                انجام شده
            </button>

            <!-- انجام نشده -->
            <button
                wire:click="$set('status', 'pending')"
                class="px-4 py-2 rounded border
               {{ $status === 'pending' ? 'bg-red-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                انجام نشده
            </button>

        </div>

        <!-- دکمه همه کاربران -->
        <button
            wire:click="$set('user', '')"
            class="px-3 py-1 border rounded
        {{ $user === '' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700' }}">
            همه کاربران
        </button>

        <!-- لیست دکمه‌ها -->
        @foreach($users as $u)
            <button
                wire:click="$set('user', {{ $u->id }})"
                class="px-3 py-1 border rounded
        {{ $user == $u->id ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                {{ $u->name }} {{ $u->family }}
            </button>
        @endforeach


    </div>

    <!-- Notes List -->
    <div class="grid grid-cols-3 gap-6">
        @foreach($notes as $note)
            <div class="p-5 rounded-xl shadow-md
            {{ $note->status === 'done' ? 'bg-green-100 border border-green-400' : 'bg-red-100 border border-red-400' }}">

                <!-- عنوان + آیکون‌ها -->
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-bold text-lg text-gray-800 truncate">{{ $note->title }}</h2>

                    <div class="flex items-center gap-2">
                        <!-- ویرایش -->
                        <button wire:click="openModal({{ $note->id }})"
                                class="w-9 h-9 bg-white rounded-full shadow flex items-center justify-center hover:bg-yellow-50 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M16.862 4.487a1.5 1.5 0 012.122 2.122l-9.193 9.193a4.5 4.5 0 01-1.591 1.034l-2.25.75.75-2.25a4.5 4.5 0 011.034-1.591l9.193-9.193z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M18 14v4.75A1.75 1.75 0 0116.25 20.5H5.75A1.75 1.75 0 014 18.75V7.75A1.75 1.75 0 015.75 6H10" />
                            </svg>
                        </button>

                        <!-- حذف -->
                        <button wire:click="delete({{ $note->id }})"
                                class="w-9 h-9 bg-white rounded-full shadow flex items-center justify-center hover:bg-red-50 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M6 7.5h12m-9 3v6m6-6v6M9.75 4.5h4.5A1.5 1.5 0 0115.75 6v1.5h-7.5V6A1.5 1.5 0 019.75 4.5z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- متن -->
                <p class="text-gray-700 mb-3">{{ Str::limit($note->content, 120) }}</p>

                <!-- خط جداکننده -->
                <hr class="border-gray-300 mb-3">

                <!-- فایل + تاریخ -->
                <div class="flex items-center justify-between">
                    <!-- فایل -->
                    @if($note->file)
                        <a href="{{ Storage::url($note->file) }}" target="_blank"
                           class="flex items-center gap-2 text-blue-700 hover:underline">
                            <div class="w-7 h-7 bg-white rounded-full shadow flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 4v16m8-8H4"/>
                                </svg>
                            </div>
                            <span class="text-sm truncate w-28">{{ basename($note->file) }}</span>
                        </a>
                    @else
                        <span class="text-gray-500 text-sm">فایلی ندارد</span>
                    @endif

                    <!-- تاریخ -->
                    <p class="text-gray-600 text-sm">{{ $note->date }}</p>
                </div>

            </div>
        @endforeach
    </div>



    <!-- Modal -->
    @if($showModal)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
            <div class="bg-white p-6 rounded shadow-lg w-1/2 relative">

                <button wire:click="closeModal" class="absolute top-2 right-2 text-gray-600">✖</button>

                <form wire:submit.prevent="save" class="space-y-4">

                    <div>
                        <label>عنوان</label>
                        <input type="text" wire:model="title" class="border p-2 w-full rounded">
                        @error('title') <span class="text-red-600">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label>متن</label>
                        <textarea wire:model="content" class="border p-2 w-full rounded h-32"></textarea>
                        @error('content') <span class="text-red-600">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label>تاریخ</label>
                        <input type="date" wire:model="date" class="border p-2 w-full rounded">
                        @error('date') <span class="text-red-600">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label>کاربر</label>
                        <select wire:model="user_id" class="border p-2 w-full rounded">
                            <option value="">انتخاب کنید…</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}">{{ $u->name }} {{ $u->family }}</option>
                            @endforeach
                        </select>
                        @error('user_id') <span class="text-red-600">{{ $message }}</span>@enderror
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" wire:model="statusField">
                        <label>انجام شده</label>
                    </div>

                    <div>
                        <label>فایل ضمیمه</label>
                        <input type="file" wire:model="file" class="border p-2 w-full rounded">
                        @error('file') <span class="text-red-600">{{ $message }}</span>@enderror
                    </div>

                    <button class="bg-green-600 text-white px-4 py-2 rounded">ذخیره</button>
                </form>

            </div>
        </div>
    @endif

</div>
