import './bootstrap';

import Alpine from 'alpinejs';
import intersect from '@alpinejs/intersect';
import { mountToolCanvas3D } from './three-studio';

Alpine.plugin(intersect);
window.Alpine = Alpine;
window.mountToolCanvas3D = mountToolCanvas3D;

function syncThemeColor(isDark) {
    const meta = document.querySelector('meta[name="theme-color"]');
    if (meta) {
        meta.setAttribute('content', isDark ? '#090A0F' : '#F8FAFC');
    }
}

document.addEventListener('alpine:init', () => {
    Alpine.store('theme', {
        init() {
            const saved = localStorage.getItem('theme');
            // Default to Modern Dark 3D Studio unless user explicitly chose light
            this.isDark = saved ? saved === 'dark' : true;
            document.documentElement.classList.toggle('dark', this.isDark);
            syncThemeColor(this.isDark);
        },
        isDark: true,
        toggle() {
            this.isDark = !this.isDark;
            document.documentElement.classList.toggle('dark', this.isDark);
            localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
            syncThemeColor(this.isDark);
        }
    });
});

// Interactive Three.js Hero 3D Stage Alpine component
window.threeHeroStage = function (tools) {
    return {
        tools,
        activeIndex: 0,
        autoRotate: true,
        controller: null,

        get activeTool() {
            return this.tools[this.activeIndex];
        },

        init() {
            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            this.autoRotate = !prefersReduced;

            this.$nextTick(() => {
                if (this.$refs.canvasHost) {
                    this.controller = mountToolCanvas3D(this.$refs.canvasHost, {
                        category: this.activeTool.id,
                        interactive: true,
                        scale: 1.05,
                    });
                }
            });
        },

        selectTool(idx) {
            this.activeIndex = idx;
            this.controller?.setCategory(this.activeTool.id);
        },

        toggleAutoRotate() {
            if (this.controller) {
                this.autoRotate = this.controller.toggleAutoRotate();
            }
        },

        resetView() {
            this.controller?.resetView();
            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            this.autoRotate = !prefersReduced;
        },

        onKeyDown(e) {
            if (!this.controller) return;
            if (e.key === 'ArrowLeft') {
                e.preventDefault();
                this.autoRotate = false;
                this.controller.nudgeRotation(-0.32, 0);
            } else if (e.key === 'ArrowRight') {
                e.preventDefault();
                this.autoRotate = false;
                this.controller.nudgeRotation(0.32, 0);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                this.autoRotate = false;
                this.controller.nudgeRotation(0, -0.22);
            } else if (e.key === 'ArrowDown') {
                e.preventDefault();
                this.autoRotate = false;
                this.controller.nudgeRotation(0, 0.22);
            } else if (e.key === ' ') {
                e.preventDefault();
                this.toggleAutoRotate();
            }
        },

        destroy() {
            this.controller?.dispose();
        }
    };
};

Alpine.start();
