<?php
/**
 * Keshav SIP Voicemail Web Interface
 * 
 * @author Savita Rani <kdkaushik@gmail.com>
 * @website https://voipbuilder.com
 */

require_once '../KeshavSipVoicemail.php';

$manager = new KeshavVoicemailManager();
$recordings = $manager->listRecordings();

// Handle delete request
if (isset($_POST['delete']) && isset($_POST['filename'])) {
    $manager->deleteRecording($_POST['filename']);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keshav SIP Voicemail Manager</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { color: #333; margin: 0; }
        .header p { color: #666; margin: 5px 0; }
        .recording { border: 1px solid #ddd; margin: 10px 0; padding: 15px; border-radius: 5px; background: #fafafa; }
        .recording-info { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .recording-controls { display: flex; gap: 10px; align-items: center; }
        audio { width: 300px; }
        button { padding: 5px 10px; border: none; border-radius: 3px; cursor: pointer; }
        .delete-btn { background: #dc3545; color: white; }
        .delete-btn:hover { background: #c82333; }
        .no-recordings { text-align: center; color: #666; padding: 40px; }
        .footer { text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎙️ Keshav SIP Voicemail Manager</h1>
            <p>Pure PHP SIP Voicemail System</p>
            <p><strong>Author:</strong> Savita Rani | <strong>Email:</strong> kdkaushik@gmail.com</p>
            <p><strong>Website:</strong> <a href="https://voipbuilder.com">voipbuilder.com</a> | <strong>Upwork:</strong> <a href="https://www.upwork.com/freelancers/savi">Savita Rani</a></p>
        </div>

        <?php if (empty($recordings)): ?>
            <div class="no-recordings">
                <h3>No voicemail recordings found</h3>
                <p>Start the SIP server to receive voicemails</p>
                <code>php server.php</code>
            </div>
        <?php else: ?>
            <h2>Voicemail Recordings (<?= count($recordings) ?>)</h2>
            
            <?php foreach ($recordings as $recording): ?>
                <div class="recording">
                    <div class="recording-info">
                        <div>
                            <strong><?= htmlspecialchars($recording['filename']) ?></strong><br>
                            <small>Size: <?= number_format($recording['size'] / 1024, 1) ?> KB | 
                            Created: <?= date('Y-m-d H:i:s', $recording['created']) ?></small>
                        </div>
                        <div class="recording-controls">
                            <audio controls>
                                <source src="../<?= htmlspecialchars($recording['path']) ?>" type="audio/wav">
                                Your browser does not support audio playback.
                            </audio>
                            <form method="post" style="display: inline;">
                                <input type="hidden" name="filename" value="<?= htmlspecialchars($recording['filename']) ?>">
                                <button type="submit" name="delete" class="delete-btn" 
                                        onclick="return confirm('Delete this recording?')">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="footer">
            <p>Keshav SIP Voicemail System - Built with ❤️ by Savita Rani</p>
            <p>VoIP Expert | 15+ Years Experience | 3CX & Grandstream Certified</p>
        </div>
    </div>
</body>
</html>