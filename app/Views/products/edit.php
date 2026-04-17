<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-warning">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">Edit Product</h4>
            </div>
            <div class="card-body">
                <form action="<?= base_url('products/update/'.$product['id']) ?>" method="POST">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" 
                               value="<?= old('name', $product['name']) ?>">
                        <small class="text-danger">
                            <?= session('validation') ? session('validation')->getError('name') : '' ?>
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?= old('description', $product['description']) ?></textarea>
                        <small class="text-danger">
                            <?= session('validation') ? session('validation')->getError('description') : '' ?>
                        </small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price (₱)</label>
                            <input type="number" step="0.01" name="price" class="form-control" 
                                   value="<?= old('price', $product['price']) ?>">
                            <small class="text-danger">
                                <?= session('validation') ? session('validation')->getError('price') : '' ?>
                            </small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stock Quantity</label>
                            <input type="number" name="stock" class="form-control" 
                                   value="<?= old('stock', $product['stock']) ?>">
                            <small class="text-danger">
                                <?= session('validation') ? session('validation')->getError('stock') : '' ?>
                            </small>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-warning">Update Product</button>
                        <a href="<?= base_url('products') ?>" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>