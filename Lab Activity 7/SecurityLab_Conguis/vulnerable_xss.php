<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vulnerable Comment Form - XSS Demo</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; display: flex; justify-content: center; padding-top: 60px; margin: 0; }
        .card { background: #fff; padding: 28px 32px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 460px; }
        h2 { margin-top: 0; color: #c0392b; }
        label { display: block; margin-top: 12px; font-weight: bold; font-size: 14px; }
        textarea { width: 100%; height: 90px; padding: 9px; margin-top: 5px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; font-family: Arial, sans-serif; }
        button { margin-top: 14px; width: 100%; padding: 10px; background: #c0392b; color: #fff; border: none; border-radius: 4px; font-size: 15px; cursor: pointer; }
        button:hover { background: #a93226; }
        .comment-box { margin-top: 20px; padding: 14px; background: #fff3cd; border: 1px solid #ffeeba; border-radius: 4px; color: #856404; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Vulnerable Comment Form (XSS)</h2>
        <form method="POST" action="">
            <label for="comment">Leave a Comment</label>
            <textarea id="comment" name="comment" placeholder="Type your comment here..."></textarea>
            <button type="submit">Post Comment</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['comment'])) {
            // Vulnerable: echoing user input directly without escaping
            echo "<div class='comment-box'><strong>Posted Comment:</strong><br>" . $_POST['comment'] . "</div>";
        }
        ?>
    </div>
</body>
</html>
