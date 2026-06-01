<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('List Book') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">

                <div class="flex flex-col md:flex-row justify-between items-center m-4 gap-4">

                    <form method="GET" action="{{ route('book.index') }}" class="flex items-center gap-2 w-full md:w-auto">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari judul atau penulis..."
                            class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm dark:bg-gray-900 dark:text-gray-300 dark:border-gray-700 w-full md:w-64">
                        <x-primary-button type="submit">
                            Cari
                        </x-primary-button>

                        @if(request('search'))
                        <x-secondary-button tag="a" href="{{ route('book.index') }}">
                            Reset
                        </x-secondary-button>
                        @endif
                    </form>

                    <div class="flex flex-wrap justify-end gap-2 w-full md:w-auto">
                        <x-primary-button tag="a" href="{{ route('book.create') }}">
                            Add Book
                        </x-primary-button>
                        <x-primary-button tag="a" href="{{ route('book.export') }}">
                            Export Book
                        </x-primary-button>
                        <x-primary-button
                            x-data=""
                            x-on:click.prevent="$dispatch('open-modal', 'import-book')">
                            import
                        </x-primary-button>
                        <x-primary-button tag="a" href="{{ route('print.pdf') }}" target="blank">
                            Print Book
                        </x-primary-button>
                    </div>
                </div>

                <x-table>
                    <x-slot name="head">
                        <th>Title</th>
                        <th>Author</th>
                        <th>Year</th>
                        <th>Publisher</th>
                        <th>City</th>
                        <th>Cover</th>
                        <th>Bookshelf</th>
                        <th>Actions</th>
                    </x-slot>
                    <x-slot name="body">
                        @forelse ($books as $book)
                        <tr>
                            <td>{{ $book->title }}</td>
                            <td>{{ $book->author }}</td>
                            <td>{{ $book->year }}</td>
                            <td>{{ $book->publisher }}</td>
                            <td>{{ $book->city }}</td>
                            <td>
                                <img src="{{ asset('storage/cover_buku/'. $book->cover) }}" alt="cover" width="100px">
                            </td>
                            <td>{{ $book->bookshelf->name}}</td>
                            <td>
                                <x-primary-button tag="a" href="{{ route('book.edit', $book->id) }}">Edit</x-primary-button>
                                <x-danger-button>Delete</x-danger-button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-gray-500 dark:text-gray-400">
                                Buku yang kamu cari tidak ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </x-slot>
                </x-table>
            </div>
        </div>
    </div>

    <x-modal name="import-book" focusable maxWidth="xl">
        <form method="post" action="{{ route('book.import') }}" class="p-6" enctype="multipart/form-data">
            @csrf

            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                {{ __('Import Data Buku') }}
            </h2>

            <div class="max-w-xl">
                <x-input-label for="cover" class="sr-only" value="File Import" />
                <x-file-input id="cover" name="file" class="mt-1 block w-full" required />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-primary-button class="ml-3">
                    {{ __('Upload') }}
                </x-primary-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>