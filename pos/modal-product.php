<!-- The Modal -->
<div class="modal fade" id="edit_<?php echo $row['item_number'];?>">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow-lg rounded">

            <!-- Modal Header -->
            <div class="modal-header bg-light">
                <h5 class="modal-title text-success font-weight-bold">
                    <?php echo $row['name'];?>
                </h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body text-center">
                <!-- Product Image -->
                <img src="../uploads/<?php echo $row['image'];?>" 
                     alt="<?php echo $row['name'];?>" 
                     class="img-fluid mb-3 rounded" 
                     style="max-height: 160px; object-fit: contain;">

                <form method="post" action="insert-item.php" class="text-left">

                    <div class="form-group mb-2">
                        <label class="font-weight-bold">Product Code:</label>
                        <span class="ml-1"><?php echo $row['item_number'];?></span>
                        <input type="hidden" name="item_number" value="<?php echo $row['item_number'];?>" required>
                        <input type="hidden" name="name" value="<?php echo $row['name'];?>" required>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold">Price:</label>
                        <span class="text-success ml-1"><?php echo asPesos($row['selling_price']);?></span>
                        <input type="hidden" name="selling_price" value="<?php echo $row['selling_price'];?>" required>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold">Stock Left:</label>
                        <span class="text-danger font-weight-bold ml-1"><?php echo $row['quantity'];?></span>
                        <input type="hidden" id="stock_<?php echo $row['item_number'];?>" name="stock"
                               value="<?php echo $row['quantity'];?>" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Quantity:</label>
                        <input type="number" class="form-control text-center" 
                               id="quantity_<?php echo $row['item_number'];?>" 
                               name="quantity" min="1" max="<?php echo $row['quantity'];?>" required>
                    </div>

                    <!-- Modal footer inside form -->
                    <div class="modal-footer px-0">
                        <button type="submit" class="btn btn-success px-4" 
                                id="add_<?php echo $row['item_number'];?>" disabled>
                            Add
                        </button>
                        <button type="button" class="btn btn-outline-secondary px-4" data-dismiss="modal">
                            Close
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
    $("#quantity_<?php echo $row['item_number'];?>").on('input', function() {
        let stock = parseInt($("#stock_<?php echo $row['item_number'];?>").val());
        let quantity = parseInt($(this).val());
        if (quantity > 0 && quantity <= stock) {
            $("#add_<?php echo $row['item_number'];?>").prop('disabled', false);
        } else {
            $("#add_<?php echo $row['item_number'];?>").prop('disabled', true);
        }
    });
</script>
