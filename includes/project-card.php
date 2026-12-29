<?php
/*
 * ONE PROJECT CARD — used by index.php and projects.php.
 * Expects $pid (the project key) and $p (its data) from includes/projects-data.php.
 */
$deskImg  = img_tag($p['desktop'] ?? '', $p['title'] . ' Desktop', 900);
$mobImg   = img_tag($p['mobile']  ?? '', $p['title'] . ' Mobile', 240);
?>
                <div class="project-card fade-up">

                    <div class="mockup-scene">
                        <div class="mockup-laptop">
                            <div class="mockup-laptop-screen<?php echo $deskImg === '' ? ' mockup-empty' : ''; ?>">
                                <?php echo $deskImg !== '' ? $deskImg : '<span>Desktop Preview</span>'; ?>
                            </div>
                            <div class="mockup-laptop-bottom">
                                <div class="mockup-laptop-stand"></div>
                            </div>
                        </div>
                        <div class="mockup-phone">
                            <div class="mockup-phone-frame">
                                <div class="mockup-phone-camera"></div>
                                <div class="mockup-phone-screen<?php echo $mobImg === '' ? ' mockup-empty' : ''; ?>">
                                    <?php echo $mobImg !== '' ? $mobImg : '<span>Mobile</span>'; ?>
                                </div>
                                <div class="mockup-phone-home"></div>
                            </div>
                        </div>
                    </div>

                    <div class="project-info">
                        <div class="project-meta">
                            <span class="project-kind<?php echo !empty($p['client_work']) ? ' is-client' : ''; ?>"><?php echo !empty($p['client_work']) ? 'Client work' : 'Showcase project'; ?></span>
                            <span class="project-tag"><?php echo htmlspecialchars($p['type']); ?></span>
                            <span class="project-tag"><?php echo htmlspecialchars($p['year']); ?></span>
                        </div>
                        <h3 class="project-title"><?php echo htmlspecialchars($p['title']); ?></h3>
                        <p class="project-desc"><?php echo htmlspecialchars($p['desc']); ?></p>
                        <div class="project-tools">
                            <?php foreach ($p['tools'] as $tool): ?>
                                <span class="tool-tag"><?php echo htmlspecialchars($tool); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="project-actions">
                            <a href="<?php echo BASE; ?>/project-detail?id=<?php echo htmlspecialchars($pid); ?>" class="btn-detail">View Details</a>
                            <?php if (!empty($p['live'])): ?>
                                <a href="<?php echo htmlspecialchars(demo_url($p['live'])); ?>" target="_blank" rel="noopener noreferrer" class="btn-live">Live Preview</a>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
