<div class="content-wrapper">
    <section class="content container-fluid">
        <div class="row">
            <!-- Surat Masuk -->
            <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-4">
            <a href="Inbox" class="info-box-link">
                <div class="modern-info-box blue-accent">
                    <span class="info-box-icon bg-gradient-blue">
                        <i class="fas fa-envelope"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Surat Masuk</span>
                        <span class="info-box-number">
                            <?php 
                                if (isset($inbox) && !empty($inbox)) {
                                    echo $inbox;
                                } else {
                                    echo '0';
                                }
                            ?>
                            <small class="unit">Records</small>
                        </span>
                        <div class="status-indicator">
                            <?php if ((int)($inbox ?? 0) > 0): ?>
                                <small class="text-success"><i class="fas fa-check-circle"></i> Available</small>
                            <?php else: ?>
                                <small class="text-warning"><i class="fas fa-clock"></i> Pending</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Surat Keluar -->
            <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-4">
    <a href="Send" class="info-box-link">
        <div class="modern-info-box green-accent">
            <span class="info-box-icon bg-gradient-green">
                <i class="fas fa-envelope-open"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Surat Keluar</span>
                <span class="info-box-number">
                    <?php 
                        if (isset($send) && !empty($send)) {
                            echo $send;
                        } else {
                            echo '0';
                        }
                    ?>
                    <small class="unit">Records</small>
                </span>
                <div class="status-indicator">
                    <?php if ((int)($send ?? 0) > 0): ?>
                        <small class="text-success"><i class="fas fa-check-circle"></i> Available</small>
                    <?php else: ?>
                        <small class="text-warning"><i class="fas fa-clock"></i> Pending</small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </a>
</div>

            <!-- Ijazah-->
            <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-4">
            <a href="Ijazah" class="info-box-link">
                <div class="modern-info-box yellow-accent">
                    <span class="info-box-icon bg-gradient-yellow">
                        <i class="fas fa-file-archive"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Ijazah</span>
                        <span class="info-box-number">
                            <?php 
                                if (isset($ijazah) && !empty($ijazah)) {
                                    echo $ijazah;
                                } else {
                                    echo '0';
                                }
                            ?>
                            <small class="unit">Records</small>
                        </span>
                        <div class="status-indicator">
                            <?php if ((int)($ijazah ?? 0) > 0): ?>
                                <small class="text-success"><i class="fas fa-check-circle"></i> Available</small>
                            <?php else: ?>
                                <small class="text-warning"><i class="fas fa-clock"></i> Pending</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Nilai Siswa -->
            <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-4">
            <a href="Nilai" class="info-box-link">
                <div class="modern-info-box red-accent">
                    <span class="info-box-icon bg-gradient-red">
                        <i class="fas fa-chart-line"></i> <!-- Updated icon for modernity -->
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Nilai Siswa</span>
                        <span class="info-box-number">
                            <?php echo $nilai ?? '0'; ?>
                            <small class="unit">Records</small>
                        </span>
                        <div class="status-indicator">
                            <?php if ((int)($nilai ?? 0) > 0): ?>
                                <small class="text-success"><i class="fas fa-check-circle"></i> Available</small>
                            <?php else: ?>
                                <small class="text-warning"><i class="fas fa-clock"></i> Pending</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Bank Soal -->
            <div class="col-lg-3 col-md-6 col-sm-6 col-12 offset-lg-4 mb-4"> <!-- Offset to center it visually -->
            <a href="Soal" class="info-box-link">
                <div class="modern-info-box maroon-accent">
                    <span class="info-box-icon bg-gradient-maroon">
                        <i class="fas fa-file-alt"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Bank Soal</span>
                        <span class="info-box-number">
                            <?php echo $soal ?? '0'; ?>
                            <small class="unit">Records</small>
                        </span>
                        <div class="status-indicator">
                            <?php if ((int)($soal ?? 0) > 0): ?>
                                <small class="text-success"><i class="fas fa-check-circle"></i> Available</small>
                            <?php else: ?>
                                <small class="text-warning"><i class="fas fa-clock"></i> Pending</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
/* Ultra Modern Attractive Background with Additional Animations */
.content-wrapper {
    background: 
        /* Multi-layered gradient for depth */
        linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%),
        /* Subtle dark overlay for contrast */
        linear-gradient(45deg, rgba(0, 0, 0, 0.05) 0%, transparent 50%, rgba(0, 0, 0, 0.05) 100%);
    background-attachment: fixed; /* Parallax effect */
    position: relative;
    min-height: 100vh;
    padding: 20px 0;
    overflow: hidden;
}

.content-wrapper::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: 
        /* Enhanced radial gradients with more glow and variety */
        radial-gradient(circle at 15% 85%, rgba(255, 255, 255, 0.2) 0%, transparent 40%),
        radial-gradient(circle at 85% 15%, rgba(120, 219, 255, 0.25) 0%, transparent 40%),
        radial-gradient(circle at 35% 65%, rgba(255, 119, 198, 0.2) 0%, transparent 40%),
        radial-gradient(circle at 70% 30%, rgba(255, 255, 255, 0.1) 0%, transparent 60%),
        /* Floating blob shapes for organic modern feel */
        radial-gradient(ellipse 100px 80px at 20% 20%, rgba(102, 126, 234, 0.15) 0%, transparent 70%),
        radial-gradient(ellipse 120px 100px at 80% 80%, rgba(246, 147, 251, 0.15) 0%, transparent 70%);
    animation: 
        enhancedFloat 30s ease-in-out infinite,
        pulseGlow 4s ease-in-out infinite alternate; /* Combined animations */
    z-index: -1;
    pointer-events: none;
    filter: blur(1px); /* Soft blur for dreamy effect */
}

.content-wrapper::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 200%; /* For seamless horizontal loop */
    height: 100%;
    background: 
        /* Enhanced walking/running particles with more variety and glow */
        radial-gradient(ellipse 5px 5px, rgba(255, 255, 255, 0.5) 0%, transparent 100%) 
        0% 25%,
        radial-gradient(ellipse 4px 4px, rgba(120, 219, 255, 0.6) 0%, transparent 100%) 
        20% 75%,
        radial-gradient(ellipse 3px 3px, rgba(255, 119, 198, 0.4) 0%, transparent 100%) 
        40% 15%,
        radial-gradient(ellipse 6px 6px, rgba(255, 255, 255, 0.45) 0%, transparent 100%) 
        60% 85%,
        radial-gradient(ellipse 2px 2px, rgba(102, 126, 234, 0.3) 0%, transparent 100%) 
        80% 50%,
        /* Duplicates for loop */
        radial-gradient(ellipse 5px 5px, rgba(255, 255, 255, 0.5) 0%, transparent 100%) 
        100% 25%,
        radial-gradient(ellipse 4px 4px, rgba(120, 219, 255, 0.6) 0%, transparent 100%) 
        120% 75%,
        radial-gradient(ellipse 3px 3px, rgba(255, 119, 198, 0.4) 0%, transparent 100%) 
        140% 15%,
        radial-gradient(ellipse 6px 6px, rgba(255, 255, 255, 0.45) 0%, transparent 100%) 
        160% 85%,
        radial-gradient(ellipse 2px 2px, rgba(102, 126, 234, 0.3) 0%, transparent 100%) 
        180% 50%;
    animation: enhancedWalkingDrift 12s linear infinite; /* Slightly faster for energy */
    z-index: -1;
    opacity: 0.8;
    box-shadow: 
        /* Add subtle glow to particles */
        0 0 10px rgba(255, 255, 255, 0.2),
        inset 0 0 20px rgba(120, 219, 255, 0.1);
}

/* Additional pseudo-element for shimmer effect */
.content-wrapper > .shimmer-overlay {
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, 
        transparent 30%, 
        rgba(255, 255, 255, 0.1) 50%, 
        transparent 70%);
    animation: shimmerWave 8s ease-in-out infinite;
    z-index: -1;
    pointer-events: none;
}

/* NEW: Additional pseudo-element for floating dots (rising animation) */
.content-wrapper::overlay-dots {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 200%; /* Extended for vertical loop */
    background: 
        /* Multiple rising dots/particles */
        radial-gradient(circle 3px, rgba(255, 255, 255, 0.6) 0%, transparent 100%) 
        10% 0%,
        radial-gradient(circle 2px, rgba(120, 219, 255, 0.5) 0%, transparent 100%) 
        30% 20%,
        radial-gradient(circle 4px, rgba(255, 119, 198, 0.4) 0%, transparent 100%) 
        50% 40%,
        radial-gradient(circle 1.5px, rgba(255, 255, 255, 0.7) 0%, transparent 100%) 
        70% 60%,
        radial-gradient(circle 3px, rgba(102, 126, 234, 0.5) 0%, transparent 100%) 
        90% 80%,
        /* More for density */
        radial-gradient(circle 2.5px, rgba(255, 119, 198, 0.3) 0%, transparent 100%) 
        20% 10%,
        radial-gradient(circle 3.5px, rgba(120, 219, 255, 0.4) 0%, transparent 100%) 
        60% 30%,
        radial-gradient(circle 2px, rgba(255, 255, 255, 0.5) 0%, transparent 100%) 
        80% 50%;
    animation: risingDots 20s linear infinite; /* Dots rise from bottom to top */
    z-index: -1;
    opacity: 0.6;
    pointer-events: none;
}

/* NEW: Pseudo-element for wave distortion (sinusoidal wave) */
.content-wrapper::wave-layer {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 200%;
    height: 50%;
    background: 
        linear-gradient(to top, rgba(246, 147, 251, 0.2) 0%, transparent 100%),
        /* Wave pattern using repeating gradients */
        repeating-linear-gradient(90deg, 
            transparent 0%, 
            transparent 2%, 
            rgba(255, 255, 255, 0.05) 2%, 
            rgba(255, 255, 255, 0.05) 4%);
    animation: waveFlow 10s ease-in-out infinite; /* Wave moves horizontally */
    z-index: -1;
    pointer-events: none;
    transform: skewY(-2deg); /* Slight skew for depth */
}

/* NEW: Pseudo-element for rotating orbs (circular motion) */
.content-wrapper::orb-rotate {
    content: '';
    position: absolute;
    top: 20%;
    left: 10%;
    width: 80px;
    height: 80px;
    background: radial-gradient(circle, rgba(120, 219, 255, 0.3) 0%, transparent 70%);
    border-radius: 50%;
    animation: orbRotate 15s linear infinite; /* Orbs rotate and orbit */
    z-index: -1;
    opacity: 0.7;
    box-shadow: 0 0 20px rgba(120, 219, 255, 0.2);
}

.content-wrapper::orb-rotate:nth-child(2) {
    top: 60%;
    left: 70%;
    background: radial-gradient(circle, rgba(255, 119, 198, 0.3) 0%, transparent 70%);
    animation-delay: -5s; /* Offset for variety */
    width: 60px;
    height: 60px;
}

@keyframes orbRotate {
    0% { 
        transform: rotate(0deg) translateX(50px) rotate(0deg); 
        opacity: 0.5;
    }
    100% { 
        transform: rotate(360deg) translateX(50px) rotate(-360deg); 
        opacity: 0.8;
    }
}

@keyframes shimmerWave {
    0% { transform: translateX(-100%) translateY(-100%) rotate(0deg); opacity: 0; }
    50% { opacity: 1; }
    100% { transform: translateX(100%) translateY(100%) rotate(5deg); opacity: 0; }
}

/* Enhanced floating animation with more fluidity */
@keyframes enhancedFloat {
    0%, 100% { 
        transform: translateY(0px) scale(1) rotate(0deg); 
        opacity: 0.7; 
        filter: blur(1px) brightness(1);
    }
    25% { 
        transform: translateY(-20px) scale(1.05) rotate(1deg); 
        opacity: 0.9; 
        filter: blur(0.5px) brightness(1.1);
    }
    50% { 
        transform: translateY(5px) scale(1.02) rotate(-0.5deg); 
        opacity: 0.8; 
        filter: blur(1.5px) brightness(0.95);
    }
    75% { 
        transform: translateY(-10px) scale(0.98) rotate(0.5deg); 
        opacity: 0.85; 
        filter: blur(0px) brightness(1.05);
    }
}

/* Enhanced walking animation with bounce and multi-direction */
@keyframes enhancedWalkingDrift {
    0% { 
        transform: translateX(0%) translateY(0px) rotate(0deg) scale(1); 
    }
    25% { 
        transform: translateX(-25%) translateY(-5px) rotate(90deg) scale(1.1); 
    }
    50% { 
        transform: translateX(-50%) translateY(3px) rotate(180deg) scale(0.95); 
    }
    75% { 
        transform: translateX(-75%) translateY(-8px) rotate(270deg) scale(1.05); 
    }
    100% { 
        transform: translateX(-100%) translateY(0px) rotate(360deg) scale(1); 
    }
}

/* NEW: Rising dots animation (vertical float up and fade) */
@keyframes risingDots {
    0% { 
        transform: translateY(100%) translateX(0px); 
        opacity: 0;
    }
    20% { opacity: 1; }
    80% { opacity: 1; }
    100% { 
        transform: translateY(-100%) translateX(20px); /* Slight horizontal drift */
        opacity: 0;
    }
}

/* NEW: Wave flow animation (horizontal wave movement) */
@keyframes waveFlow {
    0% { 
        transform: translateX(0%) skewY(-2deg); 
    }
    50% { 
        transform: translateX(-50%) skewY(2deg) scaleX(1.05); 
    }
    100% { 
        transform: translateX(-100%) skewY(-2deg); 
    }
}

/* Pulsing glow for extra attraction */
@keyframes pulseGlow {
    0% { box-shadow: 0 0 20px rgba(255, 255, 255, 0.1); }
    100% { box-shadow: 0 0 40px rgba(120, 219, 255, 0.3); }
}

/* Hover interaction: Intensify everything */
.content-wrapper:hover::before,
.content-wrapper:hover::after,
.content-wrapper:hover::overlay-dots,
.content-wrapper:hover::wave-layer,
.content-wrapper:hover::orb-rotate {
    animation-duration: 6s; /* Faster on hover */
    opacity: 1;
}

.content-wrapper:hover > .shimmer-overlay {
    animation-duration: 4s;
}


/* Optional: Add a subtle pattern overlay for more texture (if you have a pattern image) */
/*
.content-wrapper::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    opacity: 0.3;
    z-index: -1;
}
*/

/* Modern and Colorful Info Box Styles */
.modern-info-box {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
    transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.2);
    overflow: hidden;
    position: relative;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.modern-info-box:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
}

.modern-info-box::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--accent-start, #007bff) 0%, var(--accent-end, #0056b3) 100%);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.modern-info-box:hover::before {
    opacity: 1;
}

/* Accent Classes for Colorful Borders and Subtle Backgrounds */
.blue-accent {
    --accent-start: #007bff;
    --accent-end: #0056b3;
    border-image: linear-gradient(135deg, #007bff, #0056b3) 1;
    background: linear-gradient(135deg, rgba(0, 123, 255, 0.05) 0%, rgba(0, 86, 179, 0.05) 100%);
}

.green-accent {
    --accent-start: #28a745;
    --accent-end: #1e7e34;
    border-image: linear-gradient(135deg, #28a745, #1e7e34) 1;
    background: linear-gradient(135deg, rgba(40, 167, 69, 0.05) 0%, rgba(30, 126, 52, 0.05) 100%);
}

.yellow-accent {
    --accent-start: #ffc107;
    --accent-end: #e0a800;
    border-image: linear-gradient(135deg, #ffc107, #e0a800) 1;
    background: linear-gradient(135deg, rgba(255, 193, 7, 0.08) 0%, rgba(224, 168, 0, 0.08) 100%);
}

.red-accent {
    --accent-start: #dc3545;
    --accent-end: #c82333;
    border-image: linear-gradient(135deg, #dc3545, #c82333) 1;
    background: linear-gradient(135deg, rgba(220, 53, 69, 0.05) 0%, rgba(200, 35, 51, 0.05) 100%);
}

.maroon-accent {
    --accent-start: #8b0000;
    --accent-end: #a52a2a;
    border-image: linear-gradient(135deg, #8b0000, #a52a2a) 1;
    background: linear-gradient(135deg, rgba(139, 0, 0, 0.06) 0%, rgba(165, 42, 42, 0.06) 100%);
}

/* Icon Styling with Vibrant Gradients */
.info-box-icon {
    border-radius: 0 20px 20px 0;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    transition: all 0.4s ease;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    width: 80px;
}

.modern-info-box:hover .info-box-icon {
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 6px 25px var(--glow-shadow, rgba(0, 123, 255, 0.3));
}

.bg-gradient-blue {
    background: linear-gradient(135deg, #007bff 0%, #00c6ff 50%, #0056b3 100%);
    --glow-shadow: rgba(0, 123, 255, 0.4);
}

.bg-gradient-green {
    background: linear-gradient(135deg, #28a745 0%, #20c997 50%, #1e7e34 100%);
    --glow-shadow: rgba(40, 167, 69, 0.4);
}

.bg-gradient-yellow {
    background: linear-gradient(135deg, #ffc107 0%, #ffd700 50%, #e0a800 100%);
    --glow-shadow: rgba(255, 193, 7, 0.4);
}

.bg-gradient-red {
    background: linear-gradient(135deg, #dc3545 0%, #ff6b6b 50%, #c82333 100%);
    --glow-shadow: rgba(220, 53, 69, 0.4);
}

.bg-gradient-maroon {
    background: linear-gradient(135deg, #8b0000 0%, #ff4500 50%, #a52a2a 100%);
    --glow-shadow: rgba(139, 0, 0, 0.4);
}

/* Content Styling */
.info-box-content {
    padding: 20px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.info-box-text {
    font-size: 0.95rem;
    font-weight: 600;
    color: #495057;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 8px;
}

.info-box-number {
    font-size: 2.8rem;
    font-weight: 800;
    color: var(--accent-start, #007bff);
    line-height: 1;
    display: block;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    margin-bottom: 5px;
}

.info-box-number .unit {
    font-size: 0.5em;
    font-weight: 400;
    color: #adb5bd;
    vertical-align: super;
    margin-left: 5px;
}

/* Status Indicator */
.status-indicator {
    margin-top: 10px;
}

.status-indicator small {
    font-size: 0.8rem;
    display: block;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .modern-info-box .info-box-number {
        font-size: 2.2rem;
    }
    
    .info-box-icon {
        font-size: 1.5rem;
        width: 60px;
    }
    
    .info-box-content {
        padding: 15px;
    }
}

@media (max-width: 576px) {
    .modern-info-box {
        margin-bottom: 1.5rem;
    }
    
    .offset-lg-4 {
        margin-left: 0 !important;
    }
    
}

</style>
