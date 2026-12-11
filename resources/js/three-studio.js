import * as THREE from 'three';
import { RoomEnvironment } from 'three/examples/jsm/environments/RoomEnvironment.js';

function createRoundedRectShape(width, height, radius) {
    const s = new THREE.Shape();
    const x = -width / 2;
    const y = -height / 2;
    s.moveTo(x + radius, y);
    s.lineTo(x + width - radius, y);
    s.quadraticCurveTo(x + width, y, x + width, y + radius);
    s.lineTo(x + width, y + height - radius);
    s.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
    s.lineTo(x + radius, y + height);
    s.quadraticCurveTo(x, y + height, x, y + height - radius);
    s.lineTo(x, y + radius);
    s.quadraticCurveTo(x, y, x + radius, y);
    return s;
}

function createBeveledPlate(w, h, depth, radius, bevel = 0.06) {
    const shape = createRoundedRectShape(w, h, radius);
    const geo = new THREE.ExtrudeGeometry(shape, {
        depth,
        bevelEnabled: true,
        bevelThickness: bevel,
        bevelSize: bevel * 0.85,
        bevelSegments: 5,
        curveSegments: 16,
    });
    geo.center();
    return geo;
}

function buildPdfModel() {
    const group = new THREE.Group();

    const darkMetal = new THREE.MeshStandardMaterial({
        color: 0x1e1b22,
        metalness: 0.72,
        roughness: 0.28,
    });
    const crimsonAccent = new THREE.MeshPhysicalMaterial({
        color: 0xe11d48,
        metalness: 0.25,
        roughness: 0.2,
        clearcoat: 0.9,
        clearcoatRoughness: 0.12,
    });
    const frostedGlass = new THREE.MeshPhysicalMaterial({
        color: 0xffffff,
        metalness: 0.05,
        roughness: 0.12,
        transmission: 0.55,
        thickness: 0.4,
        ior: 1.45,
        transparent: true,
        opacity: 0.92,
    });
    const silverLine = new THREE.MeshStandardMaterial({
        color: 0xd4d4d8,
        metalness: 0.85,
        roughness: 0.22,
    });

    // Back stacked sheet
    const sheetBack = new THREE.Mesh(createBeveledPlate(1.55, 2.0, 0.07, 0.16, 0.04), darkMetal);
    sheetBack.position.set(-0.22, -0.14, -0.34);
    sheetBack.rotation.z = 0.09;
    group.add(sheetBack);

    // Mid crimson sheet
    const sheetMid = new THREE.Mesh(createBeveledPlate(1.58, 2.04, 0.08, 0.16, 0.04), crimsonAccent);
    sheetMid.position.set(0.14, 0.06, -0.06);
    sheetMid.rotation.z = -0.05;
    group.add(sheetMid);

    // Front glass/ceramic document plate
    const sheetFront = new THREE.Mesh(createBeveledPlate(1.62, 2.08, 0.09, 0.16, 0.045), frostedGlass);
    sheetFront.position.set(0, 0, 0.26);
    group.add(sheetFront);

    // Crimson badge pill on front
    const badge = new THREE.Mesh(createBeveledPlate(0.62, 0.24, 0.05, 0.07, 0.02), crimsonAccent);
    badge.position.set(-0.34, 0.62, 0.36);
    group.add(badge);

    // Raised metallic document text bars
    const barWidths = [1.05, 0.92, 0.76, 0.55];
    barWidths.forEach((bw, i) => {
        const bar = new THREE.Mesh(
            createBeveledPlate(bw, 0.085, 0.03, 0.035, 0.015),
            i === 2 ? crimsonAccent : silverLine
        );
        bar.position.set(-0.55 + bw / 2, 0.2 - i * 0.24, 0.35);
        group.add(bar);
    });

    // Floating orbital ring
    const ring = new THREE.Mesh(
        new THREE.TorusGeometry(1.42, 0.022, 16, 80),
        new THREE.MeshStandardMaterial({ color: 0xfb7185, metalness: 0.9, roughness: 0.2 })
    );
    ring.rotation.x = Math.PI * 0.38;
    ring.rotation.y = -0.25;
    group.add(ring);

    group.userData.animate = (t, speed) => {
        sheetBack.position.z = -0.34 - Math.sin(t * 1.4) * 0.06;
        sheetMid.position.z = -0.06 + Math.sin(t * 1.4 + 0.8) * 0.04;
        sheetFront.position.z = 0.26 + Math.sin(t * 1.4) * 0.06;
        ring.rotation.z = t * 0.45 * speed;
    };

    return group;
}

function buildImageModel() {
    const group = new THREE.Group();

    const chassis = new THREE.MeshStandardMaterial({
        color: 0x161c2c,
        metalness: 0.78,
        roughness: 0.24,
    });
    const cobalt = new THREE.MeshPhysicalMaterial({
        color: 0x3b82f6,
        metalness: 0.3,
        roughness: 0.16,
        clearcoat: 1.0,
        clearcoatRoughness: 0.1,
    });
    const lensGlass = new THREE.MeshPhysicalMaterial({
        color: 0x60a5fa,
        metalness: 0.1,
        roughness: 0.06,
        transmission: 0.7,
        thickness: 0.6,
        ior: 1.5,
        transparent: true,
        opacity: 0.9,
    });
    const chrome = new THREE.MeshStandardMaterial({
        color: 0xe2e8f0,
        metalness: 0.95,
        roughness: 0.12,
    });

    // Main camera/frame body
    const frame = new THREE.Mesh(createBeveledPlate(2.15, 1.58, 0.24, 0.24, 0.07), chassis);
    group.add(frame);

    // Top shutter bar
    const topBar = new THREE.Mesh(createBeveledPlate(0.65, 0.16, 0.18, 0.06, 0.03), cobalt);
    topBar.position.set(0.5, 0.88, 0);
    group.add(topBar);

    // Outer chrome lens barrel
    const outerRing = new THREE.Mesh(new THREE.TorusGeometry(0.56, 0.075, 24, 64), chrome);
    outerRing.position.z = 0.22;
    group.add(outerRing);

    // Inner cobalt aperture ring
    const innerRing = new THREE.Mesh(new THREE.TorusGeometry(0.41, 0.045, 20, 64), cobalt);
    innerRing.position.z = 0.32;
    group.add(innerRing);

    // Glass optical sphere
    const lens = new THREE.Mesh(new THREE.SphereGeometry(0.36, 36, 36), lensGlass);
    lens.scale.set(1, 1, 0.45);
    lens.position.z = 0.28;
    group.add(lens);

    // Floating pixel cubes orbiting frame
    const pixelGeo = new THREE.BoxGeometry(0.18, 0.18, 0.18);
    const p1 = new THREE.Mesh(pixelGeo, cobalt);
    p1.position.set(-1.28, 0.62, 0.32);
    const p2 = new THREE.Mesh(pixelGeo, chrome);
    p2.position.set(1.26, -0.58, 0.26);
    group.add(p1, p2);

    group.userData.animate = (t, speed) => {
        outerRing.rotation.z = t * 0.4 * speed;
        innerRing.rotation.z = -t * 0.7 * speed;
        p1.rotation.set(t * 0.8, t * 0.6, 0);
        p1.position.y = 0.62 + Math.sin(t * 1.8) * 0.09;
        p2.rotation.set(-t * 0.6, t * 0.9, 0);
        p2.position.y = -0.58 + Math.cos(t * 1.8) * 0.09;
    };

    return group;
}

function buildOfficeModel() {
    const group = new THREE.Group();

    const slateBody = new THREE.MeshStandardMaterial({
        color: 0x13221d,
        metalness: 0.74,
        roughness: 0.26,
    });
    const emerald = new THREE.MeshPhysicalMaterial({
        color: 0x10b981,
        metalness: 0.28,
        roughness: 0.18,
        clearcoat: 0.95,
        clearcoatRoughness: 0.1,
    });
    const mintTile = new THREE.MeshStandardMaterial({
        color: 0x6ee7b7,
        metalness: 0.45,
        roughness: 0.22,
    });
    const darkTile = new THREE.MeshStandardMaterial({
        color: 0x263832,
        metalness: 0.65,
        roughness: 0.3,
    });

    // Base slab
    const slab = new THREE.Mesh(createBeveledPlate(1.85, 1.85, 0.2, 0.22, 0.06), slateBody);
    group.add(slab);

    // 3x3 raised data grid tiles
    const tiles = [];
    for (let r = 0; r < 3; r++) {
        for (let c = 0; c < 3; c++) {
            const isAccent = (r === 0 && c === 0) || (r === 1 && c === 1) || (r === 2 && c === 2);
            const mat = isAccent ? emerald : (r === 0 ? mintTile : darkTile);
            const tile = new THREE.Mesh(createBeveledPlate(0.42, 0.42, 0.12, 0.07, 0.025), mat);
            tile.position.set((c - 1) * 0.52, (1 - r) * 0.52, 0.18);
            tile.userData.phase = r * 0.6 + c * 0.4;
            group.add(tile);
            tiles.push(tile);
        }
    }

    // Conversion orbital ring
    const ring = new THREE.Mesh(
        new THREE.TorusGeometry(1.38, 0.024, 16, 80),
        new THREE.MeshStandardMaterial({ color: 0x34d399, metalness: 0.9, roughness: 0.18 })
    );
    ring.rotation.x = Math.PI * 0.42;
    ring.rotation.y = 0.2;
    group.add(ring);

    group.userData.animate = (t, speed) => {
        tiles.forEach((tile) => {
            tile.position.z = 0.18 + Math.sin(t * 2.0 * speed + tile.userData.phase) * 0.05;
        });
        ring.rotation.z = -t * 0.5 * speed;
    };

    return group;
}

function buildArchiveModel() {
    const group = new THREE.Group();

    const gunmetal = new THREE.MeshStandardMaterial({
        color: 0x1e1b18,
        metalness: 0.82,
        roughness: 0.24,
    });
    const amber = new THREE.MeshPhysicalMaterial({
        color: 0xf59e0b,
        metalness: 0.35,
        roughness: 0.18,
        clearcoat: 1.0,
        clearcoatRoughness: 0.1,
    });
    const goldMetal = new THREE.MeshStandardMaterial({
        color: 0xfcd34d,
        metalness: 0.92,
        roughness: 0.16,
    });

    // Core precision vault cube
    const core = new THREE.Mesh(createBeveledPlate(1.42, 1.42, 1.26, 0.2, 0.09), gunmetal);
    group.add(core);

    // Interlocking amber zipper bands
    const bandX = new THREE.Mesh(createBeveledPlate(1.56, 0.26, 1.4, 0.06, 0.03), amber);
    const bandY = new THREE.Mesh(createBeveledPlate(0.26, 1.56, 1.4, 0.06, 0.03), amber);
    group.add(bandX, bandY);

    // Metallic clasp centerpiece
    const clasp = new THREE.Mesh(createBeveledPlate(0.42, 0.42, 1.54, 0.08, 0.03), goldMetal);
    group.add(clasp);

    // Floating collar ring
    const collar = new THREE.Mesh(new THREE.TorusGeometry(1.36, 0.025, 16, 80), goldMetal);
    collar.rotation.x = Math.PI * 0.36;
    group.add(collar);

    group.userData.animate = (t, speed) => {
        collar.rotation.z = t * 0.55 * speed;
        collar.rotation.y = Math.sin(t * 0.8) * 0.25;
        clasp.scale.setScalar(1 + Math.sin(t * 2.2) * 0.03);
    };

    return group;
}

const MODEL_BUILDERS = {
    pdf: buildPdfModel,
    image: buildImageModel,
    office: buildOfficeModel,
    archive: buildArchiveModel,
};

const ACCENT_LIGHTS = {
    pdf: 0xf43f5e,
    image: 0x3b82f6,
    office: 0x10b981,
    archive: 0xf59e0b,
};

export function mountToolCanvas3D(container, options = {}) {
    if (!container) return null;

    const initialCategory = options.category || 'pdf';
    const interactive = options.interactive !== false;
    const scaleFactor = options.scale || 1;
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({
            antialias: true,
            alpha: true,
            powerPreference: 'high-performance',
        });
    } catch {
        return null;
    }

    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.15;
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.domElement.style.width = '100%';
    renderer.domElement.style.height = '100%';
    renderer.domElement.style.display = 'block';
    container.innerHTML = '';
    container.appendChild(renderer.domElement);

    const scene = new THREE.Scene();

    // Studio HDRI reflections via procedural RoomEnvironment (zero external assets)
    const pmrem = new THREE.PMREMGenerator(renderer);
    const envTex = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
    scene.environment = envTex;

    const camera = new THREE.PerspectiveCamera(34, 1, 0.1, 50);
    camera.position.set(0, 0.2, 5.4);

    // Key + rim studio lights
    const keyLight = new THREE.DirectionalLight(0xffffff, 2.2);
    keyLight.position.set(4, 5, 5);
    scene.add(keyLight);

    const rimLight = new THREE.PointLight(ACCENT_LIGHTS[initialCategory] || 0x3b82f6, 16, 12);
    rimLight.position.set(-3.2, -1.6, 2.8);
    scene.add(rimLight);

    const fillLight = new THREE.DirectionalLight(0xcbd5e1, 0.9);
    fillLight.position.set(-4, 3, -3);
    scene.add(fillLight);

    const root = new THREE.Group();
    root.scale.setScalar(scaleFactor);
    scene.add(root);

    let activeModel = null;
    let currentCategory = initialCategory;
    let targetRotX = 0.22;
    let targetRotY = -0.38;
    let currentRotX = 0.22;
    let currentRotY = -0.38;
    let autoRotate = !prefersReduced;
    let isDragging = false;
    let isProcessing = false;
    let lastX = 0;
    let lastY = 0;
    let swapScale = 1;

    function loadCategory(cat) {
        if (activeModel) {
            root.remove(activeModel);
        }
        currentCategory = MODEL_BUILDERS[cat] ? cat : 'pdf';
        activeModel = MODEL_BUILDERS[currentCategory]();
        root.add(activeModel);
        rimLight.color.setHex(ACCENT_LIGHTS[currentCategory] || 0x3b82f6);
        swapScale = 0.84;
    }

    loadCategory(initialCategory);

    function resize() {
        const rect = container.getBoundingClientRect();
        const w = Math.max(1, Math.floor(rect.width));
        const h = Math.max(1, Math.floor(rect.height));
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h, false);
    }

    const resizeObserver = new ResizeObserver(resize);
    resizeObserver.observe(container);
    resize();

    // Pointer drag-to-orbit
    function onPointerDown(e) {
        if (!interactive) return;
        isDragging = true;
        autoRotate = false;
        lastX = e.clientX;
        lastY = e.clientY;
        container.setPointerCapture?.(e.pointerId);
    }

    function onPointerMove(e) {
        if (!isDragging) return;
        const dx = e.clientX - lastX;
        const dy = e.clientY - lastY;
        targetRotY += dx * 0.011;
        targetRotX = Math.max(-0.9, Math.min(0.9, targetRotX + dy * 0.009));
        lastX = e.clientX;
        lastY = e.clientY;
    }

    function onPointerUp() {
        isDragging = false;
    }

    if (interactive) {
        container.addEventListener('pointerdown', onPointerDown);
        container.addEventListener('pointermove', onPointerMove);
        container.addEventListener('pointerup', onPointerUp);
        container.addEventListener('pointercancel', onPointerUp);
    }

    const clock = new THREE.Clock();
    let rafId = 0;
    let disposed = false;

    function renderLoop() {
        if (disposed) return;
        rafId = requestAnimationFrame(renderLoop);
        if (document.hidden) return;

        const dt = Math.min(clock.getDelta(), 0.05);
        const elapsed = clock.elapsedTime;
        const speed = isProcessing ? 3.2 : 1.0;

        if ((autoRotate || isProcessing) && !isDragging) {
            targetRotY += dt * (isProcessing ? 1.85 : 0.42);
        }

        currentRotX += (targetRotX - currentRotX) * 0.1;
        currentRotY += (targetRotY - currentRotY) * 0.1;
        swapScale += (1 - swapScale) * 0.14;

        root.rotation.x = currentRotX;
        root.rotation.y = currentRotY;
        root.position.y = prefersReduced ? 0 : Math.sin(elapsed * 1.4) * 0.08;
        root.scale.setScalar(scaleFactor * swapScale);

        if (activeModel?.userData?.animate && !prefersReduced) {
            activeModel.userData.animate(elapsed, speed);
        }

        renderer.render(scene, camera);
    }

    renderLoop();

    return {
        setCategory(cat) {
            if (cat === currentCategory) return;
            loadCategory(cat);
        },
        setAutoRotate(val) {
            autoRotate = Boolean(val);
        },
        toggleAutoRotate() {
            autoRotate = !autoRotate;
            return autoRotate;
        },
        setProcessing(val) {
            isProcessing = Boolean(val);
        },
        nudgeRotation(dx, dy) {
            autoRotate = false;
            targetRotY += dx;
            targetRotX = Math.max(-0.9, Math.min(0.9, targetRotX + dy));
        },
        resetView() {
            targetRotX = 0.22;
            targetRotY = -0.38;
            autoRotate = !prefersReduced;
        },
        dispose() {
            disposed = true;
            cancelAnimationFrame(rafId);
            resizeObserver.disconnect();
            if (interactive) {
                container.removeEventListener('pointerdown', onPointerDown);
                container.removeEventListener('pointermove', onPointerMove);
                container.removeEventListener('pointerup', onPointerUp);
                container.removeEventListener('pointercancel', onPointerUp);
            }
            envTex.dispose();
            pmrem.dispose();
            renderer.dispose();
        },
    };
}
