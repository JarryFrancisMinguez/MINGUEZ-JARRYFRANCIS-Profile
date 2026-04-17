<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Product List</h2>
    <a href="<?= base_url('products/create') ?>" class="btn btn-primary">Add New Product</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Created At</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if($products): ?>
                    <?php foreach($products as $product): ?>
                    <tr>
                        <td><?= $product['id'] ?></td>
                        <td>
                            <strong><?= $product['name'] ?></strong><br>
                            <small class="text-muted"><?= substr($product['description'], 0, 50) ?>...</small>
                        </td>
                        <td>₱<?= number_format($product['price'], 2) ?></td>
                        <td><?= $product['stock'] ?></td>
                        <td><?= date('M d, Y', strtotime($product['created_at'])) ?></td>
                        <td class="text-center">
                            <a href="<?= base_url('products/edit/'.$product['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                            
                            <a href="<?= base_url('products/delete/'.$product['id']) ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this product?')">
                               Delete
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">No products found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>