<div class="overflow-x-auto rounded-xl border border-gray-200">
    <table class="w-full text-sm whitespace-nowrap">
        <thead>
            <tr class="bg-blue-600 text-white">
                <th class="px-4 py-3 text-left font-semibold">#</th>
                <th class="px-4 py-3 text-left font-semibold">Photo</th>
                <th class="px-4 py-3 text-left font-semibold">Full Name</th>
                <th class="px-4 py-3 text-left font-semibold">Email</th>
                <th class="px-4 py-3 text-left font-semibold">Phone</th>
                <th class="px-4 py-3 text-left font-semibold">Address</th>
                <th class="px-4 py-3 text-left font-semibold">Birth Date</th>
                <th class="px-4 py-3 text-left font-semibold">Birth Place</th>
                <th class="px-4 py-3 text-left font-semibold">Updated At</th>
                <th class="px-4 py-3 text-left font-semibold">Inputted By</th>
                @if(auth()->user()->role === 'admin')
                <th class="px-4 py-3 text-left font-semibold">Actions</th>
                @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($profiles as $index => $profile)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 text-gray-500">{{ $index + 1 }}</td>
                <td class="px-4 py-3">
                    @if ($profile->profile_picture)
                        <img src="{{ asset('storage/' . $profile->profile_picture) }}"
                        class="w-10 h-10 rounded-full object-cover border border-gray-200 cursor-pointer hover:opacity-80 transition"
                        onclick="openModal('{{ asset('storage/' . $profile->profile_picture) }}')"
                        title="Click to preview" />
                    @else
                        <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 text-xs">N/A</div>
                    @endif
                </td>
                <td class="px-4 py-3 font-medium text-gray-800">{{ $profile->full_name }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $profile->email }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $profile->phone_number }}</td>
                <td class="px-4 py-3 text-gray-600 max-w-xs truncate">{{ $profile->address }}</td>
                <td class="px-4 py-3 text-gray-600">{{ \Carbon\Carbon::parse($profile->birth_date)->format('d M Y') }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $profile->birth_place }}</td>
                <td class="px-4 py-3 text-gray-500">{{ $profile->updated_at->format('d M Y, H:i') }}</td>
                <td class="px-4 py-3">
                <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 text-xs font-medium px-2.5 py-1 rounded-full">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        {{ $profile->inputted_by ?? 'Unknown' }}
                    </span>
                </td>

                @if(auth()->user()->role === 'admin')
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        {{-- Edit Button --}}
                        <a href="{{ route('profile.edit', $profile->id) }}"
                            class="inline-flex items-center gap-1 bg-yellow-400 hover:bg-yellow-500 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit
                        </a>

                        {{-- Delete Button --}}
                        <form method="POST" action="{{ route('profile.destroy', $profile->id) }}"
                            onsubmit="return confirm('Are you sure you want to delete this record?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="inline-flex items-center gap-1 bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Delete
                            </button>
                        </form>
                    </div>
                </td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="{{ auth()->user()->role === 'admin' ? 11 : 10 }}"
                class="px-4 py-8 text-center text-gray-400">No data available yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>