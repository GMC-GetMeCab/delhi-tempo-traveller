<?php
// FAQ section for pages that are not built by trip-page.php / blog-post-start.php (about, services, fleet, ...).
// Set $page_faqs = [[question, answer], ...] (plain text, 4-6 questions about THIS page) before including.
// Prints the questions and the matching FAQPage schema. Styles: .page-faq in site.css.
if (basename($_SERVER['SCRIPT_FILENAME']) === 'page-faq.php') { header('Location: index.php', true, 301); exit; }
if (!empty($page_faqs)):
?>
    <section class="page-faq" id="faq">
        <div class="container">
            <div class="page-faq-head">
                <span class="eyebrow-tag">FAQs</span>
                <h2 class="section-title"><?php echo htmlspecialchars(isset($page_faq_title) ? $page_faq_title : 'Frequently Asked Questions'); ?></h2>
            </div>
            <div class="page-faq-list">
                <?php foreach ($page_faqs as $i => $faq): ?>
                    <details class="page-faq-item"<?php echo $i === 0 ? ' open' : ''; ?>>
                        <summary><?php echo htmlspecialchars($faq[0]); ?></summary>
                        <div class="answer"><?php echo htmlspecialchars($faq[1]); ?></div>
                    </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <script type="application/ld+json"><?php echo json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(function ($f) {
            return ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]];
        }, $page_faqs),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
<?php endif; ?>
