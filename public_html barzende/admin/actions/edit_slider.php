<?php
include "header.php";
include_once "db_connect.php"; // Include your database connection file

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Fetch the existing data
    $query = $conn->prepare("SELECT * FROM sliders WHERE id = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $result = $query->get_result();
    
    if ($result->num_rows == 1) {
        $slider = $result->fetch_assoc();
    } else {
        echo "Slider not found.";
        exit;
    }
    
    $query->close();
} else {
    echo "No slider ID provided";
    exit;
}
?>

<form action="update_slider.php" method="post" enctype="multipart/form-data" class="container mt-5 p-6 border rounded">
    <input type="hidden" name="id" value="<?php echo $slider['id']; ?>">

    <div class="form-group">
        <label for="title">Title</label>
        <textarea id="title" name="title" class="form-control" required><?php echo $slider['title']; ?></textarea>
    </div>

    <div class="form-group">
        <label for="subtitle">Subtitle</label>
        <input type="text" id="subtitle" name="subtitle" class="form-control" value="<?php echo $slider['subtitle']; ?>" required>
    </div>

    <div class="form-group">
        <label for="text_alignment">Text Alignment</label>
        <select id="text_alignment" name="text_alignment" class="form-control" required>
            <option value="text-center" <?php echo ($slider['text_alignment'] == 'text-center') ? 'selected' : ''; ?>>Center</option>
            <option value="text-left" <?php echo ($slider['text_alignment'] == 'text-left') ? 'selected' : ''; ?>>Left</option>
            <option value="text-right" <?php echo ($slider['text_alignment'] == 'text-right') ? 'selected' : ''; ?>>Right</option>
        </select>
    </div>

    <div class="form-group">
        <label>Current Image</label>
        <br>
        <img src="<?php echo $slider['image_url']; ?>" alt="Slider Image" class="img-thumbnail mb-3" style="width:100px; height:50px;">
        <br>
        <label for="image">New Image (if you want to change it):</label>
        <input type="file" id="image" name="image" class="form-control-file">
    </div>

    <div class="form-group mt-4">
        <button type="submit" class="btn btn-primary">Update Slider</button>
        <a href="../slider.php" class="btn btn-secondary">Cancel</a>
    </div>
</form>

<?php 
include "footer.php";
?>