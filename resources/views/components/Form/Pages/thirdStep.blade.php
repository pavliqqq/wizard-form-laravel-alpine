<div class="max-w-2xl mx-auto mt-10 mb-10 p-6 bg-white shadow rounded" x-data="thirdStepForm()">
    <div class="text-right">
        <h3 class="text-lg font-semibold mb-4">Share the event:</h3>
        <div class="flex gap-4 justify-end mb-4">
            <a
                :href="facebookUrl"
                target="_blank"
                class="bg-blue-600 hover:bg-blue-700 text-white text-center px-6 py-2 rounded w-full sm:w-auto transition-colors duration-200"
            >
                Share on Facebook
            </a>
            <a
                :href="twitterUrl"
                target="_blank"
                class="bg-blue-400 hover:bg-blue-500 text-white text-center px-6 py-2 rounded w-full sm:w-auto transition-colors duration-200"
            >
                Share on Twitter
            </a>
        </div>
    </div>

    <div class="flex justify-between items-center mt-6">
        <button
            type="button"
            @click="startOver"
            class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded transition-colors duration-200"
        >
            Start over
        </button>
        <a
            href="{{ route('all.members') }}"
            class="text-blue-600 underline"
        >
            All members (<span x-text="count"></span>)
        </a>
    </div>
</div>
