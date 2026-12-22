<form method="POST" action="<?php echo e(route($saved ? 'student.bookmarks.destroy' : 'student.bookmarks.store', $beasiswa)); ?>"
      class="liquid-favorite" data-save-url="<?php echo e(route('student.bookmarks.store', $beasiswa)); ?>" data-remove-url="<?php echo e(route('student.bookmarks.destroy', $beasiswa)); ?>" data-saved="<?php echo e($saved ? '1' : '0'); ?>">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="_method" value="DELETE" <?php if(! $saved): echo 'disabled'; endif; ?>>
    <button type="submit" class="liquid-button" aria-pressed="<?php echo e($saved ? 'true' : 'false'); ?>" aria-label="Favorit <?php echo e($beasiswa->nama ?? $beasiswa->name); ?>">
        <svg class="liquid-icon" viewBox="0 0 32 32" aria-hidden="true">
            <path d="M8 4h16a2 2 0 0 1 2 2v22l-10-6-10 6V6a2 2 0 0 1 2-2Z" />
            <path class="bookmark-fill" d="M8 4h16a2 2 0 0 1 2 2v22l-10-6-10 6V6a2 2 0 0 1 2-2Z" />
        </svg>
    </button>
    <span class="liquid-message" role="status"></span>
</form>
<?php if (! $__env->hasRenderedOnce('94481b89-6f10-4110-af7a-3100a1b4d326')): $__env->markAsRenderedOnce('94481b89-6f10-4110-af7a-3100a1b4d326'); ?>
<style>
    .liquid-favorite { display:inline-flex; align-items:center; gap:6px; margin:0; }
    .org .liquid-favorite { margin-left:auto; }
    .liquid-button { display:inline-flex; align-items:center; justify-content:center; border:0; border-radius:8px; background:transparent; padding:6px; cursor:pointer; }
    .liquid-button:hover { background:#ecfdf5; }
    .liquid-button:focus-visible { outline:2px solid #047857; outline-offset:3px; }
    .liquid-icon { width:24px; height:24px; flex:none; fill:none; stroke:#64748b; stroke-width:2; stroke-linejoin:round; transition:stroke .2s ease; }
    .bookmark-fill { fill:#059669; stroke:none; clip-path:inset(100% 0 0 0); transition:clip-path .4s ease; }
    .liquid-button[aria-pressed="true"] .liquid-icon { stroke:#059669; }
    .liquid-button[aria-pressed="true"] .bookmark-fill { clip-path:inset(0); }
    @media (prefers-reduced-motion:reduce) {
        .liquid-icon, .bookmark-fill { transition:none; }
    }
    .liquid-message { color:#b91c1c; font-size:11px; }
    .liquid-message:empty { display:none; }
</style>
<script>
    document.addEventListener('submit', async event => {
        const form = event.target.closest('.liquid-favorite');
        if (!form || !window.fetch) return;
        event.preventDefault();
        const button = form.querySelector('button');
        if (button.disabled) return;
        const message = form.querySelector('.liquid-message');
        button.disabled = true;
        message.textContent = '';
        try {
            const response = await fetch(form.action, {
                method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' }
            });
            if (!response.ok) throw new Error('Gagal');
            const result = await response.json();
            form.dataset.saved = result.saved ? '1' : '0';
            form.action = result.saved ? form.dataset.removeUrl : form.dataset.saveUrl;
            form.querySelector('[name="_method"]').disabled = !result.saved;
            button.setAttribute('aria-pressed', result.saved ? 'true' : 'false');
            const card = form.closest('[data-favorite-card]');
            if (card && !result.saved) {
                card.remove();
                if (!document.querySelector('[data-favorite-card]')) window.location.reload();
            }
        } catch (error) {
            message.textContent = 'Gagal memperbarui favorit. Coba lagi.';
        } finally {
            button.disabled = false;
        }
    });
</script>
<?php endif; ?>
<?php /**PATH C:\laragon\www\EDUGO_SCHOLARGO\resources\views/partials/liquid-heart.blade.php ENDPATH**/ ?>