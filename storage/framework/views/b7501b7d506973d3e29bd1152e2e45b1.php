<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Product Name</label>
        <input type="text" name="name" class="form-control" value="<?php echo e(old('name', $product->name ?? '')); ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-select" required>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($category->id); ?>" <?php if(old('category_id', $product->category_id ?? '') == $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Price</label>
        <input type="number" step="0.01" name="price" class="form-control" value="<?php echo e(old('price', $product->price ?? '')); ?>" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Image URL</label>
        <input type="text" name="image" class="form-control" value="<?php echo e(old('image', $product->image ?? '')); ?>">
    </div>
    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" rows="4" class="form-control"><?php echo e(old('description', $product->description ?? '')); ?></textarea>
    </div>
    <div class="col-12 form-check ms-1">
        <input type="checkbox" name="is_featured" value="1" class="form-check-input" id="is_featured" <?php if(old('is_featured', $product->is_featured ?? false)): echo 'checked'; endif; ?>>
        <label for="is_featured" class="form-check-label">Featured product</label>
    </div>
</div>
<?php /**PATH C:\laragon\www\donutsystem\resources\views/admin/products/_form.blade.php ENDPATH**/ ?>