@props(['id' => 'modal', 'title' => ''])

<div
    id="{{ $id }}"
    class="fixed inset-0 z-50 hidden items-center justify-center
           bg-gray-900/50 p-4
           [&.open]:flex">
    <div
        class="w-full max-w-lg overflow-hidden rounded-lg
               bg-white shadow-xl">

        <div
            class="modal-header flex items-center justify-between
                   border-b border-gray-200 px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-900">
                {{ $title }}
            </h2>

            <button
                type="button"
                class="modal-close rounded-md p-1 text-2xl
                       leading-none text-gray-400
                       hover:bg-gray-100 hover:text-gray-700"
                aria-label="Close modal">
                &times;
            </button>
        </div>

        {{-- The partial view from the controller is loaded in here --}}
        <div class="modal-body p-6 text-sm text-gray-700">
        </div>

    </div>
</div>