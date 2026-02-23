<?php foreach ((array) $message as $messageText): ?>
<div class="flash-success" x-data="{ show: true }" x-show="show" x-transition style="display: flex; justify-content: space-between; align-items: center;">
    <span><?= h($messageText) ?></span>
    <button @click="show = false" style="background: none; border: none; color: inherit; cursor: pointer; padding: 4px;">✕</button>
</div>
<?php endforeach; ?>
