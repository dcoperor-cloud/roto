<x-admin-layout>
    <x-slot name="header">
        <a href="{{ route('admin.products') }}" style="color: #6b7280; text-decoration: none; font-weight: 500;">Product Categories</a>
        <span style="color: #d1d5db; margin: 0 8px;">/</span>
        {{ $category->name }}
    </x-slot>

    <div x-data="{
        showModal: false,
        editMode: false,
        editId: null,
        name: '',
        price: '',
        mrp: '',
        small_description: '',
        description: '',
        specification: '',
        previewImage: null,
        previewSpecImage: null,
        is_new_arrival: false,
        formAction: '{{ route('admin.products.items.store', $category) }}',
        showViewModal: false,
        viewProduct: {},
        showDeleteModal: false,
        deleteFormAction: '',
        deleteName: '',
        openAdd() {
            this.editMode = false;
            this.editId = null;
            this.name = '';
            this.price = '';
            this.mrp = '';
            this.small_description = '';
            this.description = '';
            this.specification = '';
            this.previewImage = null;
            this.previewSpecImage = null;
            this.is_new_arrival = false;
            this.formAction = '{{ route('admin.products.items.store', $category) }}';
            this.showModal = true;
        },
        openEdit(id, data) {
            this.editMode = true;
            this.editId = id;
            this.name = data.name || '';
            this.price = data.price || '';
            this.mrp = data.mrp || '';
            this.small_description = data.small_description || '';
            this.description = data.description || '';
            this.specification = data.specification || '';
            this.previewImage = data.image || null;
            this.previewSpecImage = data.specification_image || null;
            this.is_new_arrival = data.is_new_arrival || false;
            this.formAction = '/admin/products/item/' + id;
            this.showModal = true;
        },
        openView(data) {
            this.viewProduct = data;
            this.showViewModal = true;
        },
        confirmDelete(action, name) {
            this.deleteFormAction = action;
            this.deleteName = name;
            this.showDeleteModal = true;
        },
        closeModal() {
            this.showModal = false;
        },
        closeViewModal() {
            this.showViewModal = false;
        }
    }">

        {{-- Success Message --}}
        @if (session('success'))
            <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 14px;">
                {{ session('success') }}
            </div>
        @endif

        {{-- Header Bar --}}
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <p style="font-size: 14px; color: #6b7280; margin: 0;">Total: {{ $products->count() }} products in <strong>{{ $category->name }}</strong></p>
            <button @click="openAdd()"
                style="display: flex; align-items: center; gap: 8px; padding: 10px 20px; background: #d32f2f; color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: background 0.2s;"
                onmouseover="this.style.background='#b71c1c'" onmouseout="this.style.background='#d32f2f'">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 18px; height: 18px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add Product
            </button>
        </div>

        {{-- Products Table --}}
        <div style="background: #fff; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); overflow-x: auto;">
            @if($products->isEmpty())
                <div style="text-align: center; padding: 60px 20px; color: #9ca3af;">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 48px; height: 48px; margin: 0 auto 12px; color: #d1d5db;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    <p style="font-size: 14px; margin: 0 0 4px;">No products yet</p>
                    <p style="font-size: 13px; color: #d1d5db; margin: 0;">Click "Add Product" to create your first product</p>
                </div>
            @else
                <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
                    <thead>
                        <tr style="background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                            <th style="padding: 12px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; width: 50px;">#</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; width: 70px;">Image</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Name</th>
                            <th style="padding: 12px 16px; text-align: right; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; width: 90px;">Price</th>
                            <th style="padding: 12px 16px; text-align: right; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; width: 90px;">MRP</th>
                            <th style="padding: 12px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Short Desc</th>
                            <th style="padding: 12px 16px; text-align: center; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; width: 100px;">New Arrival</th>
                            <th style="padding: 12px 16px; text-align: center; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; width: 200px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $index => $product)
                            <tr style="border-bottom: 1px solid #f3f4f6; transition: background 0.15s;"
                                onmouseover="this.style.background='#fafafa'" onmouseout="this.style.background=''">
                                <td style="padding: 12px 16px; font-size: 14px; color: #6b7280;">{{ $index + 1 }}</td>
                                <td style="padding: 12px 16px;">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                            style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid #e5e7eb;">
                                    @else
                                        <div style="width: 50px; height: 50px; background: #f3f4f6; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 20px; height: 20px; color: #d1d5db;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                </td>
                                <td style="padding: 12px 16px; font-size: 14px; font-weight: 500; color: #1f2937;">{{ $product->name }}</td>
                                <td style="padding: 12px 16px; font-size: 14px; color: #1f2937; text-align: right;">{{ $product->price ? 'AED ' . number_format($product->price, 2) : '-' }}</td>
                                <td style="padding: 12px 16px; font-size: 13px; color: #9ca3af; text-align: right; text-decoration: line-through;">{{ $product->mrp ? 'AED ' . number_format($product->mrp, 2) : '-' }}</td>
                                <td style="padding: 12px 16px; font-size: 13px; color: #6b7280; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ $product->small_description ?? '-' }}
                                </td>
                                <td style="padding: 12px 16px; text-align: center;">
                                    <form method="POST" action="{{ route('admin.products.items.toggle-new-arrival', $product) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" title="Toggle New Arrival"
                                            style="padding: 4px 12px; border: none; border-radius: 20px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s;
                                            {{ $product->is_new_arrival ? 'background: #dcfce7; color: #16a34a;' : 'background: #f3f4f6; color: #9ca3af;' }}">
                                            {{ $product->is_new_arrival ? 'Yes' : 'No' }}
                                        </button>
                                    </form>
                                </td>
                                <td style="padding: 12px 16px; text-align: center;">
                                    <div style="display: flex; gap: 6px; justify-content: center;">
                                        {{-- View --}}
                                        <button @click="openView({!! htmlspecialchars(json_encode([
                                            'name' => $product->name,
                                            'price' => $product->price,
                                            'mrp' => $product->mrp,
                                            'small_description' => $product->small_description,
                                            'description' => $product->description,
                                            'specification' => $product->specification,
                                            'image' => $product->image ? asset('storage/' . $product->image) : '',
                                            'images' => $product->images ? array_map(fn($img) => asset('storage/' . $img), $product->images) : [],
                                            'specification_image' => $product->specification_image ? asset('storage/' . $product->specification_image) : '',
                                        ]), ENT_QUOTES, 'UTF-8') !!})"
                                            title="View"
                                            style="padding: 7px; background: #f0fdf4; color: #16a34a; border: none; border-radius: 6px; cursor: pointer; transition: background 0.2s; display: flex; align-items: center; justify-content: center;"
                                            onmouseover="this.style.background='#dcfce7'" onmouseout="this.style.background='#f0fdf4'">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 16px; height: 16px;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>

                                        {{-- Edit --}}
                                        <button @click="openEdit({{ $product->id }}, {!! htmlspecialchars(json_encode([
                                            'name' => $product->name,
                                            'price' => $product->price,
                                            'mrp' => $product->mrp,
                                            'small_description' => $product->small_description,
                                            'description' => $product->description,
                                            'specification' => $product->specification,
                                            'image' => $product->image ? asset('storage/' . $product->image) : '',
                                            'specification_image' => $product->specification_image ? asset('storage/' . $product->specification_image) : '',
                                            'is_new_arrival' => (bool) $product->is_new_arrival,
                                        ]), ENT_QUOTES, 'UTF-8') !!})"
                                            title="Edit"
                                            style="padding: 7px; background: #eff6ff; color: #2563eb; border: none; border-radius: 6px; cursor: pointer; transition: background 0.2s; display: flex; align-items: center; justify-content: center;"
                                            onmouseover="this.style.background='#dbeafe'" onmouseout="this.style.background='#eff6ff'">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 16px; height: 16px;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>

                                        {{-- Delete --}}
                                        <button type="button"
                                            @click="confirmDelete('{{ route('admin.products.items.destroy', $product) }}', '{{ addslashes($product->name) }}')"
                                            title="Delete"
                                            style="padding: 7px; background: #fef2f2; color: #dc2626; border: none; border-radius: 6px; cursor: pointer; transition: background 0.2s; display: flex; align-items: center; justify-content: center;"
                                            onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='#fef2f2'">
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
        <div x-show="showModal" x-cloak
            style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 9999;"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0">

            <div @click="closeModal()"
                style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5);"></div>

            <div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: #fff; border-radius: 16px; width: 600px; max-width: 95%; max-height: 90vh; box-shadow: 0 20px 60px rgba(0,0,0,0.15); z-index: 10000; display: flex; flex-direction: column;">

                {{-- Modal Header --}}
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 20px 24px; border-bottom: 1px solid #f3f4f6; flex-shrink: 0;">
                    <h3 style="font-size: 18px; font-weight: 700; color: #1f2937; margin: 0;"
                        x-text="editMode ? 'Edit Product' : 'Add New Product'"></h3>
                    <button @click="closeModal()"
                        style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border: none; background: #f3f4f6; border-radius: 8px; cursor: pointer; color: #6b7280;"
                        onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='#f3f4f6'">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 18px; height: 18px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Modal Body (Scrollable) --}}
                <div style="overflow-y: auto; padding: 24px; flex: 1;">
                    <form :action="formAction" method="POST" enctype="multipart/form-data" id="productForm">
                        @csrf
                        <template x-if="editMode">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        {{-- Name --}}
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Product Name <span style="color: #dc2626;">*</span></label>
                            <input type="text" name="name" x-model="name" required
                                style="width: 100%; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s; box-sizing: border-box;"
                                onfocus="this.style.borderColor='#d32f2f'" onblur="this.style.borderColor='#d1d5db'"
                                placeholder="Enter product name">
                            @error('name')
                                <p style="color: #dc2626; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Price & MRP Row --}}
                        <div style="display: flex; gap: 16px; margin-bottom: 16px;">
                            <div style="flex: 1;">
                                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Price (AED )</label>
                                <input type="number" name="price" x-model="price" step="0.01" min="0"
                                    style="width: 100%; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s; box-sizing: border-box;"
                                    onfocus="this.style.borderColor='#d32f2f'" onblur="this.style.borderColor='#d1d5db'"
                                    placeholder="0.00">
                                @error('price')
                                    <p style="color: #dc2626; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div style="flex: 1;">
                                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">MRP (AED )</label>
                                <input type="number" name="mrp" x-model="mrp" step="0.01" min="0"
                                    style="width: 100%; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s; box-sizing: border-box;"
                                    onfocus="this.style.borderColor='#d32f2f'" onblur="this.style.borderColor='#d1d5db'"
                                    placeholder="0.00">
                                @error('mrp')
                                    <p style="color: #dc2626; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Small Description --}}
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Small Description</label>
                            <input type="text" name="small_description" x-model="small_description"
                                style="width: 100%; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s; box-sizing: border-box;"
                                onfocus="this.style.borderColor='#d32f2f'" onblur="this.style.borderColor='#d1d5db'"
                                placeholder="Short product summary" maxlength="255">
                            @error('small_description')
                                <p style="color: #dc2626; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Description --}}
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Description</label>
                            <textarea name="description" x-model="description" rows="3"
                                style="width: 100%; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s; box-sizing: border-box; resize: vertical;"
                                onfocus="this.style.borderColor='#d32f2f'" onblur="this.style.borderColor='#d1d5db'"
                                placeholder="Detailed product description"></textarea>
                            @error('description')
                                <p style="color: #dc2626; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Specification --}}
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Specification</label>
                            <textarea name="specification" x-model="specification" rows="3"
                                style="width: 100%; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s; box-sizing: border-box; resize: vertical;"
                                onfocus="this.style.borderColor='#d32f2f'" onblur="this.style.borderColor='#d1d5db'"
                                placeholder="Product specifications"></textarea>
                            @error('specification')
                                <p style="color: #dc2626; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Main Image --}}
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Main Image</label>
                            <input type="file" name="image" accept="image/*"
                                @change="previewImage = URL.createObjectURL($event.target.files[0])"
                                style="width: 100%; padding: 8px; border: 1px dashed #d1d5db; border-radius: 8px; font-size: 13px; cursor: pointer; box-sizing: border-box;">
                            @error('image')
                                <p style="color: #dc2626; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                            @enderror
                            <template x-if="previewImage">
                                <img :src="previewImage" style="margin-top: 10px; max-height: 100px; border-radius: 8px; border: 1px solid #e5e7eb;">
                            </template>
                        </div>

                        {{-- Multiple Images --}}
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Additional Images</label>
                            <input type="file" name="images[]" accept="image/*" multiple
                                style="width: 100%; padding: 8px; border: 1px dashed #d1d5db; border-radius: 8px; font-size: 13px; cursor: pointer; box-sizing: border-box;">
                            <p style="font-size: 11px; color: #9ca3af; margin-top: 4px;">You can select multiple images</p>
                            @error('images.*')
                                <p style="color: #dc2626; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Specification Image --}}
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Specification Image</label>
                            <input type="file" name="specification_image" accept="image/*"
                                @change="previewSpecImage = URL.createObjectURL($event.target.files[0])"
                                style="width: 100%; padding: 8px; border: 1px dashed #d1d5db; border-radius: 8px; font-size: 13px; cursor: pointer; box-sizing: border-box;">
                            @error('specification_image')
                                <p style="color: #dc2626; font-size: 12px; margin-top: 4px;">{{ $message }}</p>
                            @enderror
                            <template x-if="previewSpecImage">
                                <img :src="previewSpecImage" style="margin-top: 10px; max-height: 100px; border-radius: 8px; border: 1px solid #e5e7eb;">
                            </template>
                        </div>

                        {{-- New Arrival Toggle --}}
                        <div style="margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; padding: 12px 14px; background: #f9fafb; border-radius: 8px;">
                            <div>
                                <label style="display: block; font-size: 13px; font-weight: 600; color: #374151;">New Arrival</label>
                                <p style="font-size: 12px; color: #9ca3af; margin: 2px 0 0;">Mark this product as a new arrival</p>
                            </div>
                            <label style="position: relative; display: inline-block; width: 44px; height: 24px; cursor: pointer;">
                                <input type="checkbox" name="is_new_arrival" value="1" x-model="is_new_arrival"
                                    style="opacity: 0; width: 0; height: 0;">
                                <span :style="is_new_arrival
                                    ? 'position:absolute;top:0;left:0;right:0;bottom:0;background:#16a34a;border-radius:24px;transition:background 0.3s;'
                                    : 'position:absolute;top:0;left:0;right:0;bottom:0;background:#d1d5db;border-radius:24px;transition:background 0.3s;'"></span>
                                <span :style="is_new_arrival
                                    ? 'position:absolute;height:18px;width:18px;left:23px;bottom:3px;background:#fff;border-radius:50%;transition:left 0.3s;'
                                    : 'position:absolute;height:18px;width:18px;left:3px;bottom:3px;background:#fff;border-radius:50%;transition:left 0.3s;'"></span>
                            </label>
                        </div>
                    </form>
                </div>

                {{-- Modal Footer --}}
                <div style="display: flex; gap: 10px; justify-content: flex-end; padding: 16px 24px; border-top: 1px solid #f3f4f6; flex-shrink: 0;">
                    <button type="button" @click="closeModal()"
                        style="padding: 10px 24px; background: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer;"
                        onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='#f3f4f6'">
                        Cancel
                    </button>
                    <button type="submit" form="productForm"
                        style="padding: 10px 24px; background: #d32f2f; color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer;"
                        onmouseover="this.style.background='#b71c1c'" onmouseout="this.style.background='#d32f2f'">
                        <span x-text="editMode ? 'Update Product' : 'Add Product'"></span>
                    </button>
                </div>
            </div>
        </div>

        {{-- View Product Modal --}}
        <div x-show="showViewModal" x-cloak
            style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 9999;"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0">

            <div @click="closeViewModal()"
                style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5);"></div>

            <div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: #fff; border-radius: 16px; width: 640px; max-width: 95%; max-height: 90vh; box-shadow: 0 20px 60px rgba(0,0,0,0.15); z-index: 10000; display: flex; flex-direction: column;">

                {{-- Header --}}
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 20px 24px; border-bottom: 1px solid #f3f4f6; flex-shrink: 0;">
                    <h3 style="font-size: 18px; font-weight: 700; color: #1f2937; margin: 0;">Product Details</h3>
                    <button @click="closeViewModal()"
                        style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border: none; background: #f3f4f6; border-radius: 8px; cursor: pointer; color: #6b7280;"
                        onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='#f3f4f6'">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width: 18px; height: 18px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Body --}}
                <div style="overflow-y: auto; padding: 24px; flex: 1;">

                    {{-- Main Image --}}
                    <template x-if="viewProduct.image">
                        <div style="text-align: center; margin-bottom: 20px;">
                            <img :src="viewProduct.image" style="max-height: 200px; border-radius: 10px; border: 1px solid #e5e7eb;">
                        </div>
                    </template>

                    {{-- Name --}}
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Product Name</label>
                        <p style="font-size: 16px; font-weight: 600; color: #1f2937; margin: 0;" x-text="viewProduct.name"></p>
                    </div>

                    {{-- Price & MRP --}}
                    <div style="display: flex; gap: 24px; margin-bottom: 16px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Price</label>
                            <p style="font-size: 15px; font-weight: 600; color: #16a34a; margin: 0;" x-text="viewProduct.price ? 'AED ' + parseFloat(viewProduct.price).toFixed(2) : '-'"></p>
                        </div>
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">MRP</label>
                            <p style="font-size: 15px; color: #9ca3af; text-decoration: line-through; margin: 0;" x-text="viewProduct.mrp ? 'AED ' + parseFloat(viewProduct.mrp).toFixed(2) : '-'"></p>
                        </div>
                    </div>

                    {{-- Small Description --}}
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Small Description</label>
                        <p style="font-size: 14px; color: #4b5563; margin: 0; line-height: 1.5;" x-text="viewProduct.small_description || '-'"></p>
                    </div>

                    {{-- Description --}}
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Description</label>
                        <p style="font-size: 14px; color: #4b5563; margin: 0; line-height: 1.6; white-space: pre-wrap;" x-text="viewProduct.description || '-'"></p>
                    </div>

                    {{-- Specification --}}
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Specification</label>
                        <p style="font-size: 14px; color: #4b5563; margin: 0; line-height: 1.6; white-space: pre-wrap;" x-text="viewProduct.specification || '-'"></p>
                    </div>

                    {{-- Additional Images --}}
                    <template x-if="viewProduct.images && viewProduct.images.length > 0">
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Additional Images</label>
                            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                <template x-for="(img, i) in viewProduct.images" :key="i">
                                    <img :src="img" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid #e5e7eb;">
                                </template>
                            </div>
                        </div>
                    </template>

                    {{-- Specification Image --}}
                    <template x-if="viewProduct.specification_image">
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Specification Image</label>
                            <img :src="viewProduct.specification_image" style="max-height: 160px; border-radius: 8px; border: 1px solid #e5e7eb;">
                        </div>
                    </template>

                </div>

                {{-- Footer --}}
                <div style="display: flex; justify-content: flex-end; padding: 16px 24px; border-top: 1px solid #f3f4f6; flex-shrink: 0;">
                    <button @click="closeViewModal()"
                        style="padding: 10px 24px; background: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer;"
                        onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='#f3f4f6'">
                        Close
                    </button>
                </div>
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

                <h3 style="font-size: 18px; font-weight: 700; color: #1f2937; margin: 0 0 8px;">Delete Product</h3>
                <p style="font-size: 14px; color: #6b7280; margin: 0 0 6px;">Are you sure you want to delete</p>
                <p style="font-size: 15px; font-weight: 600; color: #1f2937; margin: 0 0 20px;" x-text="'&quot;' + deleteName + '&quot;'"></p>
                <p style="font-size: 13px; color: #9ca3af; margin: 0 0 24px;">This action cannot be undone.</p>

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

