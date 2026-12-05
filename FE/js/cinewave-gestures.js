/**
 * CineWave Interactive 3D & Gesture Motion Engine
 * - 3D Fanned Arc Carousel (swipe, drag, wheel, click, keyboard, pointer tilt)
 * - Cursor ambient spotlight
 * - 3D perspective tilt + dynamic sheen on movie cards
 * - Magnetic CTA buttons
 * - Horizontal drag-to-scroll tracks
 * - Scroll-triggered reveal & scroll progress bar
 */
(function () {
    'use strict';

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isTouchDevice = window.matchMedia('(pointer: coarse)').matches;

    // 0. LD-Phim 3-second Splash Screen (once per visit session)
    const splash = document.getElementById('ld-splash-screen');
    if (splash) {
        const storageKey = 'ld_phim_intro_shown';
        if (sessionStorage.getItem(storageKey)) {
            splash.remove();
        } else {
            const closeSplash = () => {
                if (splash.classList.contains('is-hidden')) return;
                splash.classList.add('is-hidden');
                sessionStorage.setItem(storageKey, '1');
                setTimeout(() => splash.remove(), 700);
            };
            setTimeout(closeSplash, 3000);
        }
    }

    // 1. Navbar scroll state + top scroll progress bar
    const navbar = document.querySelector('.cw-navbar');
    const progressBar = document.querySelector('.cw-scroll-progress');

    function onScroll() {
        const scrollY = window.scrollY || window.pageYOffset;
        if (navbar) {
            navbar.classList.toggle('is-scrolled', scrollY > 24);
        }
        if (progressBar) {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const pct = docHeight > 0 ? Math.min(100, (scrollY / docHeight) * 100) : 0;
            progressBar.style.width = pct.toFixed(2) + '%';
        }
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // 2. Scroll-triggered reveals
    const revealEls = document.querySelectorAll('[data-reveal]');
    if (!prefersReducedMotion && 'IntersectionObserver' in window && revealEls.length > 0) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.08, rootMargin: '0px 0px -30px 0px' }
        );
        revealEls.forEach((el) => observer.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    // 3. 3D Fanned Arc Carousel ("Tides in Motion" style)
    const deckViewport = document.querySelector('[data-3d-deck]');
    if (deckViewport) {
        const cards = Array.from(deckViewport.querySelectorAll('.cw-3d-deck-card'));
        const dots = Array.from(document.querySelectorAll('[data-deck-dot]'));
        const prevBtn = document.querySelector('[data-deck-prev]');
        const nextBtn = document.querySelector('[data-deck-next]');
        const total = cards.length;

        if (total > 0) {
            let activeIndex = Math.floor(total / 2);
            let pointerOffsetX = 0;
            let pointerOffsetY = 0;

            function wrapDiff(i, center) {
                let diff = i - center;
                if (diff > total / 2) diff -= total;
                if (diff < -total / 2) diff += total;
                return diff;
            }

            function renderDeck() {
                const isMobile = window.innerWidth < 768;
                const spacingX = isMobile ? 132 : 185;
                const arcDropY = isMobile ? 16 : 22;
                const fanAngleZ = isMobile ? 5.5 : 7;

                cards.forEach((card, i) => {
                    const diff = wrapDiff(i, activeIndex);
                    const abs = Math.abs(diff);
                    const isCenter = diff === 0;

                    card.classList.toggle('is-center', isCenter);

                    if (abs > 3) {
                        card.style.opacity = '0';
                        card.style.pointerEvents = 'none';
                        card.style.zIndex = '0';
                        card.style.transform = `translate3d(${diff * spacingX}px, 90px, -400px) scale(0.65)`;
                        return;
                    }

                    const tx = diff * spacingX + (isCenter ? pointerOffsetX * 8 : 0);
                    const ty = Math.pow(abs, 1.45) * arcDropY + (isCenter ? pointerOffsetY * 6 : 0);
                    const tz = -abs * 115 + (isCenter ? 40 : 0);
                    const rotZ = diff * fanAngleZ;
                    const rotY = -diff * 14 + (isCenter ? pointerOffsetX * 8 : 0);
                    const rotX = isCenter ? -pointerOffsetY * 8 : 0;
                    const scale = isCenter ? 1.05 : Math.max(0.74, 1 - abs * 0.085);

                    card.style.opacity = String(Math.max(0.35, 1 - abs * 0.2));
                    card.style.pointerEvents = 'auto';
                    card.style.zIndex = String(20 - Math.round(abs));
                    card.style.transform = `translate3d(${tx.toFixed(1)}px, ${ty.toFixed(1)}px, ${tz.toFixed(1)}px) rotateZ(${rotZ.toFixed(2)}deg) rotateY(${rotY.toFixed(2)}deg) rotateX(${rotX.toFixed(2)}deg) scale(${scale.toFixed(3)})`;
                });

                dots.forEach((dot, idx) => {
                    dot.classList.toggle('active', idx === activeIndex);
                });
            }

            function goTo(index) {
                activeIndex = ((index % total) + total) % total;
                renderDeck();
            }

            // Click side cards to center them; click center card to open movie detail
            cards.forEach((card, idx) => {
                card.addEventListener('click', (e) => {
                    if (deckViewport.dataset.dragMoved === '1') {
                        e.preventDefault();
                        return;
                    }
                    if (idx !== activeIndex) {
                        e.preventDefault();
                        goTo(idx);
                    } else {
                        const url = card.getAttribute('data-movie-url');
                        if (url) window.location.href = url;
                    }
                });
            });

            if (prevBtn) prevBtn.addEventListener('click', () => goTo(activeIndex - 1));
            if (nextBtn) nextBtn.addEventListener('click', () => goTo(activeIndex + 1));
            dots.forEach((dot, idx) => dot.addEventListener('click', () => goTo(idx)));

            // Drag / swipe gesture on 3D deck
            let dragStartX = 0;
            let dragging = false;

            deckViewport.addEventListener('pointerdown', (e) => {
                if (e.target.closest('button')) return;
                dragging = true;
                dragStartX = e.clientX;
                deckViewport.dataset.dragMoved = '0';
                deckViewport.classList.add('is-dragging');
            });

            window.addEventListener('pointermove', (e) => {
                if (!dragging) return;
                const deltaX = e.clientX - dragStartX;
                if (Math.abs(deltaX) > 12) {
                    deckViewport.dataset.dragMoved = '1';
                }
                if (Math.abs(deltaX) > 65) {
                    goTo(deltaX < 0 ? activeIndex + 1 : activeIndex - 1);
                    dragStartX = e.clientX;
                }
            });

            window.addEventListener('pointerup', () => {
                if (!dragging) return;
                dragging = false;
                deckViewport.classList.remove('is-dragging');
                setTimeout(() => {
                    deckViewport.dataset.dragMoved = '0';
                }, 40);
            });

            // Horizontal wheel / trackpad swipe on 3D deck
            let wheelLock = false;
            deckViewport.addEventListener('wheel', (e) => {
                const delta = Math.abs(e.deltaX) > Math.abs(e.deltaY) ? e.deltaX : 0;
                if (Math.abs(delta) < 12 || wheelLock) return;
                e.preventDefault();
                wheelLock = true;
                goTo(delta > 0 ? activeIndex + 1 : activeIndex - 1);
                setTimeout(() => { wheelLock = false; }, 260);
            }, { passive: false });

            // Subtle pointer parallax on the center card
            if (!prefersReducedMotion && !isTouchDevice) {
                deckViewport.addEventListener('pointermove', (e) => {
                    if (dragging) return;
                    const rect = deckViewport.getBoundingClientRect();
                    pointerOffsetX = (e.clientX - rect.left) / rect.width - 0.5;
                    pointerOffsetY = (e.clientY - rect.top) / rect.height - 0.5;
                    renderDeck();
                });

                deckViewport.addEventListener('pointerleave', () => {
                    pointerOffsetX = 0;
                    pointerOffsetY = 0;
                    renderDeck();
                });
            }

            // Keyboard left/right navigation
            deckViewport.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowLeft') goTo(activeIndex - 1);
                if (e.key === 'ArrowRight') goTo(activeIndex + 1);
            });

            window.addEventListener('resize', renderDeck);
            renderDeck();
        }
    }

    // 4. Drag-to-scroll for horizontal movie tracks
    document.querySelectorAll('[data-drag-scroll]').forEach((track) => {
        let isDown = false;
        let startX = 0;
        let scrollLeft = 0;
        let moved = false;

        track.addEventListener('mousedown', (e) => {
            isDown = true;
            moved = false;
            track.classList.add('is-dragging');
            startX = e.pageX - track.offsetLeft;
            scrollLeft = track.scrollLeft;
        });

        window.addEventListener('mouseup', () => {
            if (!isDown) return;
            isDown = false;
            track.classList.remove('is-dragging');
        });

        track.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - track.offsetLeft;
            const walk = (x - startX) * 1.4;
            if (Math.abs(walk) > 6) moved = true;
            track.scrollLeft = scrollLeft - walk;
        });

        track.addEventListener('click', (e) => {
            if (moved) {
                e.preventDefault();
                e.stopPropagation();
            }
        }, true);
    });

    if (!prefersReducedMotion && !isTouchDevice) {
        // 5. Cursor ambient spotlight (smooth lerp)
        const glow = document.getElementById('cw-cursor-glow');
        if (glow) {
            let targetX = -999;
            let targetY = -999;
            let curX = -999;
            let curY = -999;

            window.addEventListener('pointermove', (e) => {
                targetX = e.clientX - 270;
                targetY = e.clientY - 270;
                if (curX < -500) {
                    curX = targetX;
                    curY = targetY;
                }
            }, { passive: true });

            function animateGlow() {
                curX += (targetX - curX) * 0.14;
                curY += (targetY - curY) * 0.14;
                glow.style.transform = `translate3d(${curX.toFixed(1)}px, ${curY.toFixed(1)}px, 0)`;
                requestAnimationFrame(animateGlow);
            }
            requestAnimationFrame(animateGlow);
        }

        // 6. 3D Perspective Tilt + Sheen on Movie Cards
        document.querySelectorAll('[data-tilt-card]').forEach((card) => {
            card.addEventListener('pointermove', (e) => {
                const rect = card.getBoundingClientRect();
                const px = (e.clientX - rect.left) / rect.width;
                const py = (e.clientY - rect.top) / rect.height;
                const rotateY = (px - 0.5) * 15;
                const rotateX = (0.5 - py) * 15;

                card.style.setProperty('--mx', (px * 100).toFixed(1) + '%');
                card.style.setProperty('--my', (py * 100).toFixed(1) + '%');
                card.style.transform = `rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg) translateY(-5px) scale3d(1.03, 1.03, 1.03)`;
            });

            card.addEventListener('pointerleave', () => {
                card.style.transform = 'rotateX(0deg) rotateY(0deg) translateY(0) scale3d(1, 1, 1)';
            });
        });

        // 7. Magnetic CTA Buttons
        document.querySelectorAll('[data-magnetic]').forEach((btn) => {
            btn.addEventListener('pointermove', (e) => {
                const rect = btn.getBoundingClientRect();
                const dx = (e.clientX - rect.left - rect.width / 2) * 0.22;
                const dy = (e.clientY - rect.top - rect.height / 2) * 0.22;
                btn.style.transform = `translate3d(${dx.toFixed(1)}px, ${dy.toFixed(1)}px, 0)`;
            });

            btn.addEventListener('pointerleave', () => {
                btn.style.transform = 'translate3d(0, 0, 0)';
            });
        });
    }

    // 8. Mini Short Preview (2s Hover Hold on cards + Instant Click-to-Freeze on Waterfall)
    const previewBox = document.getElementById('ld-hover-preview');
    const waterfallStage = document.querySelector('[data-waterfall-stage]');
    const waterfallSection = waterfallStage ? waterfallStage.closest('.cw-waterfall-section') : null;
    const waterfallStatusEl = document.querySelector('[data-waterfall-status]');
    const waterfallToggleBtn = document.querySelector('[data-waterfall-toggle]');

    let manualWaterfallPaused = false;
    let shortWaterfallPaused = false;
    let activeWaterfallCard = null;

    function syncWaterfallState() {
        if (!waterfallStage) return;
        const paused = manualWaterfallPaused || shortWaterfallPaused;
        waterfallStage.classList.toggle('is-paused', paused);
        if (waterfallSection) {
            waterfallSection.classList.toggle('is-paused', paused);
        }
        if (waterfallStatusEl) {
            const label = waterfallStatusEl.querySelector('span');
            if (label) {
                if (shortWaterfallPaused) {
                    label.textContent = 'Đã dừng khung hình • Đang phát short';
                } else if (manualWaterfallPaused) {
                    label.textContent = 'Đã tạm dừng';
                } else {
                    label.textContent = 'Đang chuyển động';
                }
            }
        }
        if (waterfallToggleBtn) {
            waterfallToggleBtn.setAttribute('aria-pressed', paused ? 'true' : 'false');
            const icon = waterfallToggleBtn.querySelector('i');
            const text = waterfallToggleBtn.querySelector('span');
            if (icon) icon.className = paused ? 'bi bi-play-fill me-1' : 'bi bi-pause-fill me-1';
            if (text) text.textContent = paused ? 'Tiếp tục' : 'Tạm dừng';
        }
    }

    if (previewBox) {
        const videoEl = document.getElementById('ld-preview-video');
        const fallbackImg = document.getElementById('ld-preview-fallback');
        const titleEl = document.getElementById('ld-preview-title');
        const metaEl = document.getElementById('ld-preview-meta');
        const watchBtn = document.getElementById('ld-preview-watch-btn');
        const detailBtn = document.getElementById('ld-preview-detail-btn');
        const favForm = document.getElementById('ld-preview-fav-form');
        const muteBtn = document.getElementById('ld-preview-mute');
        const closeBtn = document.getElementById('ld-preview-close');
        const timerBadge = document.getElementById('ld-preview-timer');
        const endedOverlay = document.getElementById('ld-preview-ended');
        const endedWatchBtn = document.getElementById('ld-preview-ended-watch');

        const PREVIEW_LIMIT_SECONDS = 18;
        let holdTimer = null;
        let countdownInterval = null;
        let closeTimer = null;
        let activeCard = null;
        let previewMode = 'hover'; // 'hover' | 'click'

        function stopPreview() {
            clearTimeout(holdTimer);
            clearTimeout(closeTimer);
            clearInterval(countdownInterval);
            if (activeCard) {
                activeCard.classList.remove('is-holding');
                activeCard = null;
            }
            if (activeWaterfallCard) {
                activeWaterfallCard.classList.remove('is-active-short');
                activeWaterfallCard = null;
            }
            if (shortWaterfallPaused) {
                shortWaterfallPaused = false;
                syncWaterfallState();
            }
            previewMode = 'hover';
            previewBox.classList.remove('is-open');
            previewBox.setAttribute('aria-hidden', 'true');
            if (videoEl) {
                videoEl.pause();
                videoEl.removeAttribute('src');
                videoEl.load();
            }
        }

        function updateMuteIcon() {
            if (!muteBtn || !videoEl) return;
            const icon = muteBtn.querySelector('i');
            if (!icon) return;
            icon.className = videoEl.muted ? 'bi bi-volume-mute-fill' : 'bi bi-volume-up-fill';
        }

        if (muteBtn && videoEl) {
            muteBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                videoEl.muted = !videoEl.muted;
                updateMuteIcon();
            });
        }

        if (closeBtn) {
            closeBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                stopPreview();
            });
        }

        function openPreviewForCard(card, mode) {
            previewMode = mode || 'hover';

            const rect = card.getBoundingClientRect();
            const boxWidth = Math.min(340, window.innerWidth - 24);
            const boxHeight = 295;

            let left = rect.left + rect.width / 2 - boxWidth / 2;
            let top = rect.top + rect.height / 2 - boxHeight / 2;

            left = Math.max(12, Math.min(window.innerWidth - boxWidth - 12, left));
            top = Math.max(70, Math.min(window.innerHeight - boxHeight - 12, top));

            previewBox.style.left = left.toFixed(0) + 'px';
            previewBox.style.top = top.toFixed(0) + 'px';

            const movieId = card.dataset.movieId;
            const title = card.dataset.movieTitle || '';
            const poster = card.dataset.moviePoster || '';
            const videoSrc = card.dataset.movieVideo || '';
            const detailUrl = card.dataset.movieDetail || '#';
            const watchUrl = card.dataset.movieWatch || '#';
            const meta = card.dataset.movieMeta || '';

            titleEl.textContent = title;
            metaEl.textContent = meta;
            watchBtn.href = watchUrl;
            detailBtn.href = detailUrl;
            endedWatchBtn.href = watchUrl;
            if (favForm && movieId) {
                favForm.action = '/favorites/' + movieId;
            }

            endedOverlay.classList.add('d-none');

            if (videoSrc) {
                fallbackImg.classList.add('d-none');
                videoEl.classList.remove('d-none');
                videoEl.src = videoSrc;
                videoEl.muted = true;
                videoEl.currentTime = 0;
                updateMuteIcon();
                videoEl.play().catch(() => {});
            } else {
                videoEl.classList.add('d-none');
                fallbackImg.src = poster;
                fallbackImg.classList.remove('d-none');
            }

            let remaining = PREVIEW_LIMIT_SECONDS;
            timerBadge.textContent = remaining + 's';
            clearInterval(countdownInterval);
            countdownInterval = setInterval(() => {
                remaining -= 1;
                if (remaining <= 0) {
                    clearInterval(countdownInterval);
                    timerBadge.textContent = '0s';
                    if (videoEl) videoEl.pause();
                    endedOverlay.classList.remove('d-none');
                } else {
                    timerBadge.textContent = remaining + 's';
                }
            }, 1000);

            previewBox.classList.add('is-open');
            previewBox.setAttribute('aria-hidden', 'false');
        }

        // Standard cards: 2-second hover hold (desktop fine pointer only)
        if (!prefersReducedMotion && !isTouchDevice) {
            document.querySelectorAll('[data-preview-card]').forEach((card) => {
                card.addEventListener('mouseenter', () => {
                    if (previewMode === 'click' && previewBox.classList.contains('is-open')) {
                        return;
                    }
                    clearTimeout(closeTimer);
                    clearTimeout(holdTimer);
                    if (activeCard && activeCard !== card) {
                        activeCard.classList.remove('is-holding');
                    }
                    activeCard = card;
                    card.classList.add('is-holding');

                    holdTimer = setTimeout(() => {
                        card.classList.remove('is-holding');
                        openPreviewForCard(card, 'hover');
                    }, 2000);
                });

                card.addEventListener('mouseleave', () => {
                    clearTimeout(holdTimer);
                    card.classList.remove('is-holding');
                    if (previewMode === 'hover') {
                        closeTimer = setTimeout(() => {
                            if (!previewBox.matches(':hover')) {
                                stopPreview();
                            }
                        }, 140);
                    }
                });
            });

            previewBox.addEventListener('mouseenter', () => {
                clearTimeout(closeTimer);
            });

            previewBox.addEventListener('mouseleave', () => {
                if (previewMode === 'hover') {
                    closeTimer = setTimeout(stopPreview, 180);
                }
            });
        }

        // Waterfall cards: immediate freeze + short video at clicked card position
        const waterfallCards = document.querySelectorAll('[data-waterfall-card]');
        if (waterfallCards.length > 0 && waterfallStage) {
            function triggerWaterfallCard(card) {
                if (activeWaterfallCard === card && previewBox.classList.contains('is-open') && previewMode === 'click') {
                    stopPreview();
                    return;
                }

                if (activeWaterfallCard) {
                    activeWaterfallCard.classList.remove('is-active-short');
                }
                activeWaterfallCard = card;
                card.classList.add('is-active-short');

                shortWaterfallPaused = true;
                syncWaterfallState();
                openPreviewForCard(card, 'click');
            }

            waterfallCards.forEach((card) => {
                card.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    triggerWaterfallCard(card);
                });

                card.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        triggerWaterfallCard(card);
                    }
                });
            });

            document.addEventListener('click', (e) => {
                if (previewMode !== 'click' || !previewBox.classList.contains('is-open')) return;
                if (previewBox.contains(e.target) || e.target.closest('[data-waterfall-card]')) return;
                stopPreview();
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && previewBox.classList.contains('is-open')) {
                    stopPreview();
                }
            });
        }

        if (waterfallToggleBtn && waterfallStage) {
            waterfallToggleBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (shortWaterfallPaused || manualWaterfallPaused) {
                    manualWaterfallPaused = false;
                    if (shortWaterfallPaused) {
                        stopPreview();
                    } else {
                        syncWaterfallState();
                    }
                } else {
                    manualWaterfallPaused = true;
                    syncWaterfallState();
                }
            });
        }

        window.addEventListener('scroll', () => {
            if (previewBox.classList.contains('is-open')) {
                stopPreview();
            }
        }, { passive: true });
    }

    // 9. Bidirectional Scroll Load & Edge-Fade (contents blur/dim when leaving top or bottom of viewport)
    const scrollFadeEls = Array.from(document.querySelectorAll('[data-scroll-fade]'));
    if (!prefersReducedMotion && scrollFadeEls.length > 0) {
        let fadeRafId = null;

        function clamp(val, min, max) {
            return Math.min(max, Math.max(min, val));
        }

        function updateScrollFade() {
            fadeRafId = null;
            const vh = window.innerHeight || document.documentElement.clientHeight;
            const navH = navbar ? navbar.offsetHeight : 64;

            scrollFadeEls.forEach((el) => {
                const rect = el.getBoundingClientRect();
                const isTall = el.dataset.scrollFade === 'tall' || rect.height >= vh * 0.55;

                if (rect.bottom <= 0 || rect.top >= vh) {
                    const dir = rect.bottom <= 0 ? -1 : 1;
                    el.style.opacity = '0.08';
                    el.style.filter = 'blur(5px)';
                    el.style.transform = `translate3d(0, ${(dir * 20).toFixed(1)}px, 0) scale(0.955)`;
                    return;
                }

                const topStart = isTall ? vh * 0.42 : Math.max(navH + 40, vh * 0.28);
                const topEnd = navH * 0.35;
                const topVis = rect.bottom >= topStart
                    ? 1
                    : clamp((rect.bottom - topEnd) / Math.max(1, topStart - topEnd), isTall ? 0.14 : 0.12, 1);

                const botStart = isTall ? vh * 0.72 : vh * 0.76;
                const botEnd = vh * 1.02;
                const botVis = rect.top <= botStart
                    ? 1
                    : clamp((botEnd - rect.top) / Math.max(1, botEnd - botStart), isTall ? 0.14 : 0.12, 1);

                const visibility = Math.min(topVis, botVis);

                if (visibility >= 0.995) {
                    el.style.opacity = '1';
                    el.style.filter = 'none';
                    el.style.transform = 'none';
                } else {
                    const dir = topVis < botVis ? -1 : 1;
                    const blurPx = (1 - visibility) * 5.2;
                    const shiftY = dir * (1 - visibility) * 20;
                    const scale = 0.955 + 0.045 * visibility;

                    el.style.opacity = visibility.toFixed(3);
                    el.style.filter = `blur(${blurPx.toFixed(2)}px)`;
                    el.style.transform = `translate3d(0, ${shiftY.toFixed(1)}px, 0) scale(${scale.toFixed(3)})`;
                }
            });
        }

        function requestFadeUpdate() {
            if (fadeRafId !== null) return;
            fadeRafId = requestAnimationFrame(updateScrollFade);
        }

        window.addEventListener('scroll', requestFadeUpdate, { passive: true });
        window.addEventListener('resize', requestFadeUpdate, { passive: true });
        updateScrollFade();
    }
})();
