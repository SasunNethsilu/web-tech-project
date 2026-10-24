<div class="listing-form-card">
    <h1><?php echo htmlspecialchars($form_heading) ?></h1>
    <p class="form-subtitle"><?php echo htmlspecialchars($form_subtitle) ?></p>

    <?php if ($error){ ?>
        <div class="form-error"><?php echo htmlspecialchars($error) ?></div>
    <?php } ?>

    <form method="post" enctype="multipart/form-data" class="listing-form" onsubmit="return validateListing()">

        <!-- Title -->
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" maxlength="150"
                   placeholder="e.g. Database Systems textbook"
                   value="<?php echo htmlspecialchars($title) ?>" required>
        </div>

        <!-- Category + condition -->
        <div class="form-row">
            <div class="form-group">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Choose a category</option>
                    <?php foreach ($categories as $c){ ?>
                        <option value="<?php echo (int)$c['id'] ?>" <?php echo $category_id === (int)$c['id'] ? 'selected' : '' ?>>
                            <?php echo htmlspecialchars($c['name']) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label for="condition">Condition</label>
                <select id="condition" name="condition" required>
                    <?php foreach ($conditions as $key => $label){ ?>
                        <option value="<?php echo htmlspecialchars($key) ?>" <?php echo $condition === $key ? 'selected' : '' ?>>
                            <?php echo htmlspecialchars($label) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <!-- Price -->
        <div class="form-group">
            <label for="price">Price</label>
            <div class="price-wrapper">
                <span class="price-prefix">Rs.</span>
                <input type="number" id="price" name="price" min="0.01" step="0.01"
                       placeholder="e.g. 3500" value="<?php echo htmlspecialchars($price) ?>" required>
            </div>
        </div>

        <!-- Description -->
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5"
                      placeholder="Describe the item: what it is, how old it is, any damage, where you can meet..."
                      required><?php echo htmlspecialchars($description) ?></textarea>
        </div>

        <!-- Photo -->
        <div class="form-group">
            <label for="image">Photo <span class="optional">(optional)</span></label>
            <div class="upload-box">
                <?php if (!empty($current_img)){ ?>
                    <p class="field-hint">Current photo</p>
                    <img src="<?php echo htmlspecialchars($current_img) ?>" class="image-preview" alt="Current photo">
                <?php } ?>

                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
                <p class="field-hint">JPG, PNG or WebP, up to 2 MB.</p>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary"><?php echo htmlspecialchars($submit_label) ?></button>
            <a href="<?php echo htmlspecialchars($cancel_url) ?>" class="btn-outline">Cancel</a>
        </div>
    </form>
</div>