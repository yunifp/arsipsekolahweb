<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Backup & Restore Database</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 40px;
            width: 90%;
            max-width: 800px;
            text-align: center;
        }

        .header {
            background-color: #3498db;
            color: white;
            padding: 20px;
            border-radius: 8px 8px 0 0;
            margin-bottom: 30px;
        }

        .header i {
            margin-right: 10px;
        }

        .content {
            padding: 30px;
        }

        p {
            color: #555;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .icon-database {
            font-size: 70px;
            color: #3498db;
            margin-bottom: 20px;
        }

        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #2ecc71;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .button:hover {
            background-color: #27ae60;
        }

        .restore-section {
            margin-top: 40px;
            border-top: 1px solid #eee;
            padding-top: 30px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: #333;
            font-weight: bold;
        }

        input[type="file"] {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-bottom: 20px;
            width: 100%;
            box-sizing: border-box;
        }

        .restore-button {
            background-color: #e74c3c;
        }

        .restore-button:hover {
            background-color: #c0392b;
        }

        .alert {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 15px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-database"></i> Backup & Restore Database</h1>
        </div>
        <div class="content">
            <section>
                <h2 class="icon-database"><i class="fas fa-database"></i></h2>
                <p>Klik tombol di bawah ini untuk mengunduh backup database Anda. Pastikan Anda melakukan backup secara berkala untuk menjaga keamanan data.</p>
                <a href="<?php echo site_url('backup/download'); ?>" class="button">
                    <i class="fas fa-cloud-download-alt"></i> Backup Database
                </a>
            </section>

            <section class="restore-section">
                <h2>Restore Database</h2>
                <p>Pilih file `.sql` yang telah Anda backup untuk melakukan restore database.</p>
                <?php if (isset($restore_message)): ?>
                    <div class="alert <?php echo ($restore_status === 'success') ? 'alert-success' : 'alert-danger'; ?>">
                        <?php echo $restore_message; ?>
                    </div>
                <?php endif; ?>
                <form method="post" enctype="multipart/form-data" action="<?php echo site_url('backup/restore'); ?>">
                    <label for="sql_file">Pilih File .sql:</label>
                    <input type="file" name="sql_file" id="sql_file" required>
                    <button type="submit" class="button restore-button">
                        <i class="fas fa-upload"></i> Restore Database
                    </button>
                </form>
            </section>
        </div>
    </div>
</body>
</html>