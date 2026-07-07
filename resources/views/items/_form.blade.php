@csrf

<div class="form-grid">
    <div class="form-field">
        <label for="name">Item name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $item->name ?? '') }}" required>
    </div>

    <div class="form-field">
        <label for="category">Category</label>
        <input type="text" id="category" name="category" value="{{ old('category', $item->category ?? '') }}" placeholder="e.g. Electronics">
    </div>

    <div class="form-field">
        <label for="price">Price ($)</label>
        <input type="number" step="0.01" min="0" id="price" name="price" value="{{ old('price', $item->price ?? '') }}" required>
    </div>

    <div class="form-field">
        <label for="quantity">Quantity</label>
        <input type="number" min="0" id="quantity" name="quantity" value="{{ old('quantity', $item->quantity ?? 0) }}" required>
    </div>

    <div class="form-field">
        <label for="reorder_level">Reorder level</label>
        <input type="number" min="0" id="reorder_level" name="reorder_level" value="{{ old('reorder_level', $item->reorder_level ?? 5) }}">
    </div>

    <div class="form-field">
        <label for="image">Photo</label>
        <input type="file" id="image" name="image" accept="image/*">
    </div>

    <div class="form-field form-field-wide">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4">{{ old('description', $item->description ?? '') }}</textarea>
    </div>

    <div class="form-field form-field-checkbox">
        <label>
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
            Active (visible in inventory)
        </label>
    </div>
</div>
