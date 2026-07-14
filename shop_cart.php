<form action="manage_cart.php" method="POST">
    <div class="card product-card">
        <img src="<?php echo $row['image_url']; ?>" class="card-img-top">
        <div class="card-body text-center">
            <h5><?php echo $row['name']; ?></h5>
            <p>₹<?php echo $row['price']; ?></p>
            
            <input type="hidden" name="p_id" value="<?php echo $row['id']; ?>">
            <input type="hidden" name="p_name" value="<?php echo $row['name']; ?>">
            <input type="hidden" name="p_price" value="<?php echo $row['price']; ?>">
            
            <button type="submit" name="add_to_cart" class="btn btn-warning w-100">Add to Cart 🛒</button>
        </div>
    </div>
</form>