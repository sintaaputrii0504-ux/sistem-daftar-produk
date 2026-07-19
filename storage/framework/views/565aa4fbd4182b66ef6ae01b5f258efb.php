<h1>Daftar Produk</h1>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Nama Produk</th>
        <th>Harga (Rp)</th>
        <th>Stok</th>
    </tr>
    <?php $__currentLoopData = $produks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
     <tr>
        <td><?php echo e($produk->nama_produk); ?></td>
        <td><?php echo e(number_format($produk->harga, 0, ',', '.')); ?></td>
         <td><?php echo e($produk->stok); ?></td>
     </tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
<?php /**PATH C:\Users\HP5CD\OneDrive\Documents\sintaputri-laravel\resources\views/produk/list.blade.php ENDPATH**/ ?>