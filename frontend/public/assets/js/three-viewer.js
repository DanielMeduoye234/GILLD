/**
 * GILLD Atelier — Interactive 3D Studio Inspector
 * Dual-mode WebGL engine:
 *   1) True 360° .glb/.gltf models via THREE.GLTFLoader
 *   2) Luxury Spatial 3D Bag Stage preserving 100% of the studio photograph's real craft & look
 */

class GilldThreeViewer {
    constructor(containerId, options = {}) {
        this.container = document.getElementById(containerId);
        if (!this.container) return;

        this.options = Object.assign({
            imageUrl: null,
            modelUrl: null,
            modelType: 'spatial_3d',
            silhouette: 'crescent',
            baseColor: '#141312',
            hardware: 'Champagne Gold',
            removeBg: true,
            autoRotate: true
        }, options);

        this.imageUrl = this.options.imageUrl;
        this.modelUrl = this.options.modelUrl;
        this.modelType = this.options.modelType;
        this.currentSilhouette = this.options.silhouette;
        this.removeBg = Boolean(this.options.removeBg);
        this.autoRotate = Boolean(this.options.autoRotate);
        this.mode = this.modelUrl ? 'glb' : 'spatial_3d';
        this.isDragging = false;
        this.targetYaw = 0;
        this.targetPitch = 0;
        this.currentYaw = 0;
        this.currentPitch = 0;
        this._loadSeq = 0;

        this.init();
    }

    init() {
        const width = this.container.clientWidth || 600;
        const height = this.container.clientHeight || 500;

        this.scene = new THREE.Scene();

        this.camera = new THREE.PerspectiveCamera(36, width / height, 0.1, 100);
        this.camera.position.set(0, 0.06, 4.15);
        this.camera.lookAt(0, 0, 0);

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

        this.setupLighting();
        this.setupControls();

        if (this.modelUrl) {
            this.loadGlbModel(this.modelUrl);
        } else if (this.imageUrl) {
            this.loadImage3D(this.imageUrl);
        } else {
            this.loadBag(this.currentSilhouette);
        }

        window.addEventListener('resize', () => {
            if (!this.container) return;
            const w = this.container.clientWidth;
            const h = this.container.clientHeight;
            if (!w || !h) return;
            this.camera.aspect = w / h;
            this.camera.updateProjectionMatrix();
            this.renderer.setSize(w, h);
        });

        this.clock = new THREE.Clock();
        this.animate = this.animate.bind(this);
        requestAnimationFrame(this.animate);
    }

    setupLighting() {
        this.hemi = new THREE.HemisphereLight(0xfcfbf9, 0xd8cfc4, 1.0);
        this.scene.add(this.hemi);

        this.dirLight1 = new THREE.DirectionalLight(0xfffdfa, 1.45);
        this.dirLight1.position.set(3.5, 5, 4);
        this.dirLight1.castShadow = true;
        this.scene.add(this.dirLight1);

        this.dirLight2 = new THREE.DirectionalLight(0xc5a880, 0.85);
        this.dirLight2.position.set(-4, 3, -3);
        this.scene.add(this.dirLight2);
    }

    setStudioEnvironment(preset) {
        const stageEl = this.container && this.container.parentElement;
        if (preset === 'daylight') {
            this.hemi.color.setHex(0xfcfbf9);
            this.dirLight1.color.setHex(0xffffff);
            this.dirLight1.intensity = 1.45;
            if (stageEl) stageEl.style.background = 'linear-gradient(to bottom, #F7F6F2, #EEECE6)';
        } else if (preset === 'golden') {
            this.hemi.color.setHex(0xfce8cc);
            this.dirLight1.color.setHex(0xffcb85);
            this.dirLight1.intensity = 1.8;
            if (stageEl) stageEl.style.background = 'radial-gradient(circle at 50% 45%, #FBF3E7 0%, #EFE2CE 100%)';
        } else if (preset === 'noir') {
            this.hemi.color.setHex(0xd8dde4);
            this.dirLight1.color.setHex(0xffffff);
            this.dirLight1.intensity = 1.85;
            if (stageEl) stageEl.style.background = 'radial-gradient(circle at 50% 45%, #272421 0%, #11100F 100%)';
        }
    }

    setupControls() {
        let startX = 0, startY = 0;
        const dom = this.renderer.domElement;

        dom.addEventListener('mousedown', (e) => {
            this.isDragging = true;
            startX = e.clientX;
            startY = e.clientY;
        });

        window.addEventListener('mouseup', () => {
            this.isDragging = false;
        });

        window.addEventListener('mousemove', (e) => {
            if (!this.isDragging) return;
            const dx = e.clientX - startX;
            const dy = e.clientY - startY;
            startX = e.clientX;
            startY = e.clientY;

            if (this.mode === 'glb' || this.mode === 'procedural') {
                this.targetYaw += dx * 0.009;
                this.targetPitch = Math.max(-0.85, Math.min(0.85, this.targetPitch + dy * 0.007));
            } else {
                // Constrained luxury 3D Spatial Arc (±36° yaw, ±14° pitch)
                this.targetYaw = Math.max(-0.62, Math.min(0.62, this.targetYaw + dx * 0.0055));
                this.targetPitch = Math.max(-0.24, Math.min(0.24, this.targetPitch + dy * 0.004));
            }
        });

        dom.addEventListener('wheel', (e) => {
            e.preventDefault();
            this.camera.position.z = Math.max(2.5, Math.min(6.4, this.camera.position.z + e.deltaY * 0.0025));
        }, { passive: false });

        dom.addEventListener('touchstart', (e) => {
            if (e.touches.length === 1) {
                this.isDragging = true;
                startX = e.touches[0].clientX;
                startY = e.touches[0].clientY;
            }
        }, { passive: true });

        dom.addEventListener('touchend', () => { this.isDragging = false; });

        dom.addEventListener('touchmove', (e) => {
            if (!this.isDragging || e.touches.length !== 1) return;
            const dx = e.touches[0].clientX - startX;
            const dy = e.touches[0].clientY - startY;
            startX = e.touches[0].clientX;
            startY = e.touches[0].clientY;

            if (this.mode === 'glb' || this.mode === 'procedural') {
                this.targetYaw += dx * 0.01;
                this.targetPitch = Math.max(-0.85, Math.min(0.85, this.targetPitch + dy * 0.008));
            } else {
                this.targetYaw = Math.max(-0.62, Math.min(0.62, this.targetYaw + dx * 0.006));
                this.targetPitch = Math.max(-0.24, Math.min(0.24, this.targetPitch + dy * 0.0045));
            }
        }, { passive: true });
    }

    clearStage() {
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
        this.modelUrl = modelUrl;
        try {
            const group = await window.GilldImage3DMesh.loadGlbGroup(modelUrl, { size: 2.35 });
            if (seq !== this._loadSeq) return;
            this.clearStage();
            this.mode = 'glb';
            this.bagGroup = group;
            this.targetYaw = 0.25;
            this.targetPitch = 0.05;
            this.scene.add(this.bagGroup);
        } catch (err) {
            console.warn('GLB load failed, falling back to spatial photo:', err);
            if (this.imageUrl) {
                await this.loadImage3D(this.imageUrl);
            }
        }
    }

    async loadImage3D(imageUrl, precomputedMaps = null) {
        const seq = ++this._loadSeq;
        this.imageUrl = imageUrl;
        this.modelUrl = null;
        this.modelType = 'spatial_3d';

        if (window.GilldImage3DMesh && imageUrl) {
            try {
                const maps = precomputedMaps || await window.GilldImage3DMesh.reconstructFromUrl(imageUrl, {
                    removeBg: this.removeBg
                });
                if (seq !== this._loadSeq) return null;

                const { group, shadowMesh } = await window.GilldImage3DMesh.buildSpatialBagGroup(maps, { size: 2.45 });
                if (seq !== this._loadSeq) return null;

                this.clearStage();
                this.mode = 'spatial_3d';
                this.bagGroup = group;
                this.shadowMesh = shadowMesh;
                this.scene.add(this.shadowMesh);
                this.scene.add(this.bagGroup);
                return maps;
            } catch (err) {
                console.warn('Spatial 3D fallback to procedural:', err);
            }
        }

        if (seq === this._loadSeq) {
            this.loadBag(this.currentSilhouette);
        }
        return null;
    }

    async loadFromFile(file, silhouetteHint = null) {
        if (!file || !window.GilldImage3DMesh) return null;
        const maps = await window.GilldImage3DMesh.reconstructFromFile(file, {
            removeBg: this.removeBg,
            silhouetteHint: silhouetteHint || this.currentSilhouette
        });
        await this.loadImage3D(maps.source_preview || maps.albedo_map, maps);
        return maps;
    }

    loadBag(silhouette) {
        this.clearStage();
        this.mode = 'procedural';
        this.currentSilhouette = silhouette;
        this.bagGroup = window.GilldBag3D.buildBag(silhouette, {
            baseColor: this.options.baseColor,
            hardware: this.options.hardware
        });
        this.scene.add(this.bagGroup);
    }

    resetView() {
        this.targetYaw = 0;
        this.targetPitch = 0;
        this.camera.position.z = 4.15;
    }

    toggleAutoRotate() {
        this.autoRotate = !this.autoRotate;
        return this.autoRotate;
    }

    animate() {
        requestAnimationFrame(this.animate);
        const t = this.clock.getElapsedTime();

        if (this.bagGroup) {
            if (this.mode === 'glb' || this.mode === 'procedural') {
                if (this.autoRotate && !this.isDragging) {
                    this.targetYaw += 0.005;
                }
                this.currentYaw += (this.targetYaw - this.currentYaw) * 0.08;
                this.currentPitch += (this.targetPitch - this.currentPitch) * 0.08;
                this.bagGroup.rotation.y = this.currentYaw;
                this.bagGroup.rotation.x = this.currentPitch;
            } else {
                const floatY = Math.sin(t * 1.35) * 0.04;
                this.bagGroup.position.y = floatY;

                if (this.autoRotate && !this.isDragging) {
                    const idleYaw = Math.sin(t * 0.6) * 0.25;
                    const idlePitch = Math.cos(t * 0.45) * 0.04;
                    this.currentYaw += (idleYaw - this.currentYaw) * 0.045;
                    this.currentPitch += (idlePitch - this.currentPitch) * 0.045;
                    this.targetYaw = this.currentYaw;
                    this.targetPitch = this.currentPitch;
                } else {
                    this.currentYaw += (this.targetYaw - this.currentYaw) * 0.09;
                    this.currentPitch += (this.targetPitch - this.currentPitch) * 0.09;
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

window.GilldThreeViewer = GilldThreeViewer;
