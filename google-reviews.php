<?php if (basename($_SERVER['SCRIPT_FILENAME']) === 'google-reviews.php') { header('Location: index.php', true, 301); exit; } ?>
<?php /* Customer reviews box: sends people to the real reviews on our Google Business Profile (no made-up reviews on the site) */ ?>
<div class="google-reviews reveal">
    <div class="gr-ico"><i class="fab fa-google"></i></div>
    <div class="gr-text">
        <strong>Read what our customers say on Google</strong>
        <span>Every review is from a real customer, on our Google Business Profile. Travelled with us? Your review helps other families choose.</span>
    </div>
    <div class="gr-actions">
        <a class="btn btn-primary" href="<?php echo htmlspecialchars($biz_map_link); ?>" target="_blank" rel="noopener"><i class="fab fa-google"></i> See Google reviews</a>
        <a class="btn btn-outline" href="https://wa.me/917290885949?text=<?php echo rawurlencode('Hi, I travelled with Delhi Tempo Traveller on Rent and want to share my feedback.'); ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Share feedback</a>
    </div>
</div>
