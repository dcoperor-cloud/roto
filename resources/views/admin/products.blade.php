<x-admin-layout>
    <x-slot name="header">Product Categories</x-slot>

    <div x-data="{
        showModal: false,
        editMode: false,
        editId: null,
        name: '',
        formAction: '{{ route('admin.products.store') }}',
        showDeleteModal: false,
        deleteFormAction: '',
        deleteName: '',
        openAdd() {
            this.editMode = false;
            this.editId = null;
            this.name = '';
            this.formAction = '{{ route('admin.products.store') }}';
            this.showModal = true;
        },
        openEdit(id, name) {
            this.editMode = true;
            this.editId = id;
            this.name = name;
            this.formAction = '/admin/products/' + id;
            this.showModal = true;
        },
        confirmDelete(action, name) {
            this.deleteFormAction = action;
            this.deleteName = name;
            this.showDeleteModal = true;
        },
        closeModal() {
            this.showModal = false;
        }
    }">

        {{-- Success Message --}}
        @if (session('success'))
            <div
                style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 14px;">
                {{ session('success') }}
            </div>
        @endif

        {{-- Header Bar --}}
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <p style="font-size: 14px; color: #6b7280; margin: 0;">Total: {{ $categories->count() }} categories</p>
            <button @click="openAdd()"
                style="display: flex; align-items: center; gap: 8px; padding: 10px 20px; background: #d32f2f; color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background 0.2s;"
                onmouseover="this.style.background='#b71c1c'" onmouseout="this.style.background='#d32f2f'">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 18px; height: 18px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add Category
            </button>
        </div>

        {{-- Categories Table --}}
        <div style="background: #fff; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); overflow: hidden;">
            @if($categories->isEmpty())
                <div style="text-align: center; padding: 60px 20px; color: #9ca3af;">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        style="width: 48px; height: 48px; margin: 0 auto 12px; color: #d1d5db;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <p style="font-size: 14px; margin: 0 0 4px;">No categories yet</p>
                    <p style="font-size: 13px; color: #d1d5db; margin: 0;">Click "Add Category" to create your first
                        category</p>
                </div>
            @else
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                            <th
                                style="padding: 12px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; width: 60px;">
                                #</th>
                            <th
                                style="padding: 12px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">
                                Category Name</th>
                            <th
                                style="padding: 12px 16px; text-align: center; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; width: 100px;">
                                Products</th>
                            <th
                                style="padding: 12px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; width: 130px;">
                                Created</th>
                            <th
                                style="padding: 12px 16px; text-align: center; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; width: 220px;">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $index => $category)
                            <tr style="border-bottom: 1px solid #f3f4f6; transition: background 0.15s;"
                                onmouseover="this.style.background='#fafafa'" onmouseout="this.style.background=''">
                                <td style="padding: 12px 16px; font-size: 14px; color: #6b7280;">{{ $index + 1 }}</td>
                                <td style="padding: 12px 16px; font-size: 14px; font-weight: 500; color: #1f2937;">
                                    {{ $category->name }}</td>
                                <td style="padding: 12px 16px; text-align: center;">
                                    <span
                                        style="display: inline-block; padding: 2px 10px; background: #f3f4f6; border-radius: 12px; font-size: 13px; font-weight: 600; color: #4b5563;">
                                        {{ $category->products_count }}
                                    </span>
                                </td>
                                <td style="padding: 12px 16px; font-size: 13px; color: #6b7280;">
                                    {{ $category->created_at->format('d M Y') }}</td>
                                <td style="padding: 12px 16px; text-align: center;">
                                    <div style="display: flex; gap: 6px; justify-content: center;">
                                        {{-- Products --}}
                                        <a href="{{ route('admin.products.items', $category) }}"
                                            title="Products"
                                            style="padding: 7px; background: #f0fdf4; color: #16a34a; border: none; border-radius: 6px; cursor: pointer; transition: background 0.2s; display: flex; align-items: center; justify-content: center; text-decoration: none;"
                                            onmouseover="this.style.background='#dcfce7'"
                                            onmouseout="this.style.background='#f0fdf4'">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 16px; height: 16px;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                            </svg>
                                        </a>

                                        {{-- Edit --}}
                                        <button @click="openEdit({{ $category->id }}, '{{ addslashes($category->name) }}')"
                                            title="Edit"
                                            style="padding: 7px; background: #eff6ff; color: #2563eb; border: none; border-radius: 6px; cursor: pointer; transition: background 0.2s; display: flex; align-items: center; justify-content: center;"
                                            onmouseover="this.style.background='#dbeafe'"
                                            onmouseout="this.style.background='#eff6ff'">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 16px; height: 16px;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>

                                        {{-- Delete --}}
                                        <button type="button"
                                            @click="confirmDelete('{{ route('admin.products.destroy', $category) }}', '{{ addslashes($category->name) }}')"
                                            title="Delete"
                                            style="padding: 7px; background: #fef2f2; color: #dc2626; border: none; border-radius: 6px; cursor: pointer; transition: background 0.2s; display: flex; align-items: center; justify-content: center;"
                                            onmouseover="this.style.background='#fee2e2'"
                                            onmouseout="this.style.background='#fef2f2'">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 16px; height: 16px;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        {{-- Add/Edit Modal --}}
        <div x-show="showModal" x-cloak style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 9999;"
            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

            <div @click="closeModal()"
                style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5);"></div>

            <div
                style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: #fff; border-radius: 16px; padding: 28px; width: 440px; max-width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.15); z-index: 10000;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3 style="font-size: 18px; font-weight: 700; color: #1f2937; margin: 0;"
                        x-text="editMode ? 'Edit Category' : 'Add New Category'"></h3>
                    <button @click="closeModal()"
                        style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border: none; background: #f3f4f6; border-radius: 8px; cursor: pointer; color: #6b7280;"
                        onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='#f3f4f6'">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 18px; height: 18px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form :action="formAction" method="POST">
                    @csrf
                    <template x-if="editMode">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div style="margin-bottom: 20px;">
                        <label
                            style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Category
                            Name</label>
                        <input type="text" name="name" x-model="name" required
                            style="width: 100%; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s; box-sizing: border-box;"
                            onfocus="this.style.borderColor='#d32f2f'" onblur="this.style.borderColor='#d1d5db'"
                            placeholder="Enter category name">
                        @error('name')
                            <p style="color: #dc2626; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div style="display: flex; gap: 10px; justify-content: flex-end;">
                        <button type="button" @click="closeModal()"
                            style="padding: 10px 24px; background: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer;"
                            onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='#f3f4f6'">
                            Cancel
                        </button>
                        <button type="submit"
                            style="padding: 10px 24px; background: #d32f2f; color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer;"
                            onmouseover="this.style.background='#b71c1c'" onmouseout="this.style.background='#d32f2f'">
                            <span x-text="editMode ? 'Update Category' : 'Add Category'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Delete Confirmation Modal --}}
        <div x-show="showDeleteModal" x-cloak
            style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 9999;"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0">

            <div @click="showDeleteModal = false"
                style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5);"></div>

            <div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: #fff; border-radius: 16px; padding: 28px; width: 400px; max-width: 90%; box-shadow: 0 20px 60px rgba(0,0,0,0.15); z-index: 10000; text-align: center;">

                {{-- Warning Icon --}}
                <div style="width: 56px; height: 56px; background: #fef2f2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                    <svg fill="none" viewBox="0 0 24 24" stroke="#dc2626" style="width: 28px; height: 28px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>

                <h3 style="font-size: 18px; font-weight: 700; color: #1f2937; margin: 0 0 8px;">Delete Category</h3>
                <p style="font-size: 14px; color: #6b7280; margin: 0 0 6px;">Are you sure you want to delete</p>
                <p style="font-size: 15px; font-weight: 600; color: #1f2937; margin: 0 0 12px;" x-text="'&quot;' + deleteName + '&quot;'"></p>
                <p style="font-size: 13px; color: #ef4444; font-weight: 500; margin: 0 0 24px;">⚠ All products in this category will also be deleted.</p>

                <div style="display: flex; gap: 12px; justify-content: center;">
                    <button @click="showDeleteModal = false"
                        style="padding: 10px 28px; background: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer;"
                        onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='#f3f4f6'">
                        Cancel
                    </button>
                    <form :action="deleteFormAction" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            style="padding: 10px 28px; background: #dc2626; color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer;"
                            onmouseover="this.style.background='#b91c1c'" onmouseout="this.style.background='#dc2626'">
                            Yes, Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-admin-layout>