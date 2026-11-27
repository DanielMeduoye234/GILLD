/**
 * GILLD Atelier — Three.js 3D Flow Showcase Engine
 * Renders real product bag photographs on a luxury Spatial 3D stage (or true 360° .glb models),
 * preserving 100% of each bag's authentic leather texture, hardware, and studio craft.
 */

class GilldThreeFlow {
    constructor(containerId, options = {}) {
        this.container = document.getElementById(containerId);
        if (!this.container) return;

        this.options = Object.assign({
            imageUrl: '/assets/images/bags/arcadian-crescent.png',
            modelUrl: null,
            initialSilhouette: 'crescent',
            removeBg: true,
            autoRotate: true
        }, options);

        this.currentImageUrl = this.options.imageUrl;
        this.currentModelUrl = this.options.modelUrl;
        this.currentSilhouette = this.options.initialSilhouette;
        this.removeBg = this.options.removeBg;
        this.mode = 'spatial_3d';
        this.mouse = { x: 0, y: 0, targetX: 0, targetY: 0 };
        this.isDragging = false;
        this.previousMousePosition = { x: 0, y: 0 };
        this.targetYaw = 0;
        this.targetPitch = 0;
        this.currentYaw = 0;
        this.currentPitch = 0;
        this._loadSeq = 0;

        this.init();
    }

    init() {
        const width = this.container.clientWidth || 800;
        const height = this.container.clientHeight || 550;

        this.scene = new THREE.Scene();

        this.camera = new THREE.PerspectiveCamera(36, width / height, 0.1, 100);
        this.camera.position.set(0, 0.08, 4.15);

        this.renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
        this.renderer.setSize(width, height);
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        this.renderer.shadowMap.enabled = true;
        this.renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        if (typeof THREE.SRGBColorSpace !== 'undefined') {
            this.renderer.outputColorSpace = THREE.SRGBColorSpace;
        }

        this.container.innerHTML = '';
        this.container.appendChild(this.renderer.domElement);

        this.setupLights();

        // Delicate Atelier Pedestal Ring
        const ringGeo = new THREE.RingGeometry(1.55, 1.565, 64);
        const ringMat = new THREE.MeshBasicMaterial({ color: 0xc5a880, opacity: 0.25, transparent: true, side: THREE.DoubleSide });
        const pedestalRing = new THREE.Mesh(ringGeo, ringMat);
        pedestalRing.rotation.x = -Math.PI / 2;
        pedestalRing.position.y = -1.36;
        this.scene.add(pedestalRing);

        if (this.currentModelUrl) {
            this.loadGlbModel(this.currentModelUrl);
        } else {
            this.loadProductImage(this.currentImageUrl, {
                silhouette: this.currentSilhouette,
                removeBg: this.removeBg
            });
        }

        this.setupEvents();

        this.clock = new THREE.Clock();
        this.animate = this.animate.bind(this);
        requestAnimationFrame(this.animate);
    }

    setupLights() {
        this.hemiLight = new THREE.HemisphereLight(0xfcfbf9, 0xd8cfc4, 1.0);
        this.scene.add(this.hemiLight);

        this.keyLight = new THREE.DirectionalLight(0xfffaf0, 1.45);
        this.keyLight.position.set(3, 4.5, 4);
        this.keyLight.castShadow = true;
        this.scene.add(this.keyLight);

        this.rimLight = new THREE.DirectionalLight(0xc5a880, 0.85);
        this.rimLight.position.set(-3, 2, -2.5);
        this.scene.add(this.rimLight);
    }

    clearBag() {
        if (this.bagGroup) {
            this.scene.remove(this.bagGroup);
            this.bagGroup = null;
        }
        if (this.shadowMesh) {
            this.scene.remove(this.shadowMesh);
            this.shadowMesh = null;
        }
    }

    async loadGlbModel(modelUrl) {
        const seq = ++this._loadSeq;
        this.currentModelUrl = modelUrl;
        try {
            const group = await window.GilldImage3DMesh.loadGlbGroup(modelUrl, { size: 2.35 });
            if (seq !== this._loadSeq) return;
            this.clearBag();
            this.mode = 'glb';
            this.bagGroup = group;
            this.scene.add(this.bagGroup);
        } catch (err) {
            console.warn('GLB load fallback to spatial photo:', err);
            await this.loadProductImage(this.currentImageUrl);
        }
    }

    async loadProductImage(imageUrl, opts = {}) {
        const seq = ++this._loadSeq;
        this.currentImageUrl = imageUrl || this.currentImageUrl;
        this.currentModelUrl = opts.modelUrl || null;
        if (opts.silhouette) this.currentSilhouette = opts.silhouette;
        if (opts.removeBg !== undefined) this.removeBg = Boolean(opts.removeBg);

        if (this.currentModelUrl) {
            return this.loadGlbModel(this.currentModelUrl);
        }

        if (window.GilldImage3DMesh && this.currentImageUrl) {
            try {
                const maps = opts.precomputedMaps || await window.GilldImage3DMesh.reconstructFromUrl(this.currentImageUrl, {
                    removeBg: this.removeBg
                });
                if (seq !== this._loadSeq) return null;

                const { group, shadowMesh } = await window.GilldImage3DMesh.buildSpatialBagGroup(maps, { size: 2.48 });
                if (seq !== this._loadSeq) return null;

                this.clearBag();
                this.mode = 'spatial_3d';
                this.bagGroup = group;
                this.shadowMesh = shadowMesh;
                this.scene.add(this.shadowMesh);
                this.scene.add(this.bagGroup);
                return maps;
            } catch (err) {
                console.warn('Spatial 3D fallback:', err);
            }
        }
        return null;
    }

    async loadUploadedFile(file) {
        if (!file || !window.GilldImage3DMesh) return null;
        const maps = await window.GilldImage3DMesh.reconstructFromFile(file, {
            removeBg: this.removeBg,
            silhouetteHint: this.currentSilhouette
        });
        await this.loadProductImage(maps.source_preview || maps.albedo_map, {
            precomputedMaps: maps
        });
        return maps;
    }

    setStudioEnvironment(preset) {
        const parent = this.container && this.container.parentElement;
        if (preset === 'daylight') {
            this.hemiLight.color.setHex(0xfcfbf9);
            this.keyLight.color.setHex(0xfffaf0);
            this.keyLight.intensity = 1.45;
            if (parent) parent.style.background = '';
        } else if (preset === 'golden') {
            this.hemiLight.color.setHex(0xfce8cc);
            this.keyLight.color.setHex(0xffcb85);
            this.keyLight.intensity = 1.75;
            if (parent) parent.style.background = 'radial-gradient(circle at 50% 45%, #FBF4E9 0%, #EFE4D2 100%)';
        } else if (preset === 'noir') {
            this.hemiLight.color.setHex(0xd8dde4);
            this.keyLight.color.setHex(0xffffff);
            this.keyLight.intensity = 1.8;
            if (parent) parent.style.background = 'radial-gradient(circle at 50% 45%, #272421 0%, #11100F 100%)';
        }
    }

    setupEvents() {
        const dom = this.renderer.domElement;

        window.addEventListener('resize', () => {
            if (!this.container) return;
            const w = this.container.clientWidth;
            const h = this.container.clientHeight;
            if (!w || !h) return;
            this.camera.aspect = w / h;
            this.camera.updateProjectionMatrix();
            this.renderer.setSize(w, h);
        });

        dom.addEventListener('mousemove', (e) => {
            const rect = dom.getBoundingClientRect();
            this.mouse.targetX = ((e.clientX - rect.left) / rect.width) * 2 - 1;
            this.mouse.targetY = -(((e.clientY - rect.top) / rect.height) * 2 - 1);

            if (this.isDragging && this.bagGroup) {
                const dx = e.clientX - this.previousMousePosition.x;
                const dy = e.clientY - this.previousMousePosition.y;
                this.previousMousePosition = { x: e.clientX, y: e.clientY };

                if (this.mode === 'glb') {
                    this.targetYaw += dx * 0.009;
                    this.targetPitch = Math.max(-0.75, Math.min(0.75, this.targetPitch + dy * 0.007));
                } else {
                    this.targetYaw = Math.max(-0.62, Math.min(0.62, this.targetYaw + dx * 0.0055));
                    this.targetPitch = Math.max(-0.24, Math.min(0.24, this.targetPitch + dy * 0.004));
                }
            }
        });

        dom.addEventListener('mousedown', (e) => {
            this.isDragging = true;
            this.previousMousePosition = { x: e.clientX, y: e.clientY };
        });

        window.addEventListener('mouseup', () => {
            this.isDragging = false;
        });

        dom.addEventListener('touchstart', (e) => {
            if (e.touches.length === 1) {
                this.isDragging = true;
                this.previousTouchX = e.touches[0].clientX;
            }
        }, { passive: true });

        dom.addEventListener('touchend', () => {
            this.isDragging = false;
        });

        dom.addEventListener('touchmove', (e) => {
            if (e.touches.length === 1 && this.bagGroup) {
                const touch = e.touches[0];
                const dx = touch.clientX - (this.previousTouchX || touch.clientX);
                if (this.mode === 'glb') {
                    this.targetYaw += dx * 0.011;
                } else {
                    this.targetYaw = Math.max(-0.62, Math.min(0.62, this.targetYaw + dx * 0.006));
                }
                this.previousTouchX = touch.clientX;
            }
        }, { passive: true });
    }

    animate() {
        requestAnimationFrame(this.animate);
        const t = this.clock.getElapsedTime();

        this.mouse.x += (this.mouse.targetX - this.mouse.x) * 0.05;
        this.mouse.y += (this.mouse.targetY - this.mouse.y) * 0.05;

        if (this.bagGroup) {
            if (this.mode === 'glb') {
                const floatY = Math.sin(t * 1.4) * 0.05;
                this.bagGroup.position.y = floatY;
                if (!this.isDragging) {
                    this.targetYaw += 0.0045;
                }
                this.currentYaw += (this.targetYaw - this.currentYaw) * 0.08;
                this.currentPitch += (this.targetPitch - this.currentPitch) * 0.08;
                this.bagGroup.rotation.y = this.currentYaw;
                this.bagGroup.rotation.x = this.currentPitch;
            } else {
                const floatY = Math.sin(t * 1.45) * 0.055;
                this.bagGroup.position.y = floatY;

                if (!this.isDragging) {
                    const idleYaw = Math.sin(t * 0.65) * 0.24 + this.mouse.x * 0.22;
                    const idlePitch = -this.mouse.y * 0.09;
                    this.currentYaw += (idleYaw - this.currentYaw) * 0.05;
                    this.currentPitch += (idlePitch - this.currentPitch) * 0.05;
                    this.targetYaw = this.currentYaw;
                    this.targetPitch = this.currentPitch;
                } else {
                    this.currentYaw += (this.targetYaw - this.currentYaw) * 0.1;
                    this.currentPitch += (this.targetPitch - this.currentPitch) * 0.1;
                }

                this.bagGroup.rotation.y = this.currentYaw;
                this.bagGroup.rotation.x = this.currentPitch;

                if (this.shadowMesh) {
                    this.shadowMesh.position.x = this.currentYaw * 0.12;
                    this.shadowMesh.scale.setScalar(1.0 - floatY * 1.0);
                }
            }
        }

        this.renderer.render(this.scene, this.camera);
    }
}

window.GilldThreeFlow = GilldThreeFlow;
