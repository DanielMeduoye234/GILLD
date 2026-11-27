/**
 * GILLD Atelier — Three.js Procedural Bag Geometry Generator
 * Generates high-fidelity luxury leather bag 3D models with PBR leather and hardware materials.
 */

window.GilldBag3D = (function() {
    // Shared materials generator
    function createMaterials(options = {}) {
        const leatherColor = options.baseColor || '#141312';
        const hardwareType = options.hardware || 'Champagne Gold';
        const roughness = options.roughness !== undefined ? options.roughness : 0.38;

        // Leather PBR Material
        const leatherMat = new THREE.MeshStandardMaterial({
            color: new THREE.Color(leatherColor),
            roughness: roughness,
            metalness: 0.05,
            bumpScale: 0.02
        });

        // Hardware PBR Material
        let hwColor = 0xd4af37; // gold
        let hwMetalness = 0.92;
        let hwRoughness = 0.18;

        if (hardwareType === 'Brushed Palladium' || hardwareType === 'Silver') {
            hwColor = 0xe0e0e0;
            hwRoughness = 0.25;
        } else if (hardwareType === 'Matte Noir' || hardwareType === 'Black') {
            hwColor = 0x181818;
            hwMetalness = 0.5;
            hwRoughness = 0.6;
        }

        const hardwareMat = new THREE.MeshStandardMaterial({
            color: new THREE.Color(hwColor),
            metalness: hwMetalness,
            roughness: hwRoughness
        });

        // Edge lacquer material (slightly darker and glossier)
        const edgeColor = new THREE.Color(leatherColor).multiplyScalar(0.7);
        const edgeMat = new THREE.MeshStandardMaterial({
            color: edgeColor,
            roughness: 0.3,
            metalness: 0.1
        });

        return { leatherMat, hardwareMat, edgeMat };
    }

    // 1. Crescent Silhouette
    function buildCrescentBag(options = {}) {
        const group = new THREE.Group();
        const { leatherMat, hardwareMat } = createMaterials(options);

        // Body: curved extruded saddle form
        const bodyShape = new THREE.Shape();
        bodyShape.moveTo(-1.2, 0.4);
        bodyShape.bezierCurveTo(-1.4, -0.6, -0.8, -1.1, 0, -1.2);
        bodyShape.bezierCurveTo(0.8, -1.1, 1.4, -0.6, 1.2, 0.4);
        bodyShape.bezierCurveTo(0.8, 0.1, -0.8, 0.1, -1.2, 0.4);

        const extrudeSettings = {
            depth: 0.7,
            bevelEnabled: true,
            bevelSegments: 6,
            steps: 4,
            bevelSize: 0.1,
            bevelThickness: 0.08
        };

        const bodyGeo = new THREE.ExtrudeGeometry(bodyShape, extrudeSettings);
        bodyGeo.center();
        const bodyMesh = new THREE.Mesh(bodyGeo, leatherMat);
        bodyMesh.castShadow = true;
        bodyMesh.receiveShadow = true;
        group.add(bodyMesh);

        // Shoulder Strap (Arch)
        const curve = new THREE.CatmullRomCurve3([
            new THREE.Vector3(-1.1, 0.3, 0),
            new THREE.Vector3(-0.9, 1.3, 0),
            new THREE.Vector3(0, 1.6, 0),
            new THREE.Vector3(0.9, 1.3, 0),
            new THREE.Vector3(1.1, 0.3, 0)
        ]);
        const strapGeo = new THREE.TubeGeometry(curve, 32, 0.05, 8, false);
        const strapMesh = new THREE.Mesh(strapGeo, leatherMat);
        strapMesh.castShadow = true;
        group.add(strapMesh);

        // Gold Ring clasps at anchors
        [-1.1, 1.1].forEach(x => {
            const ringGeo = new THREE.TorusGeometry(0.09, 0.024, 12, 24);
            const ringMesh = new THREE.Mesh(ringGeo, hardwareMat);
            ringMesh.position.set(x, 0.35, 0);
            ringMesh.rotation.y = Math.PI / 2;
            group.add(ringMesh);
        });

        // Center Sculptural Buckle Plaque
        const buckleGeo = new THREE.CylinderGeometry(0.12, 0.12, 0.04, 32);
        const buckle = new THREE.Mesh(buckleGeo, hardwareMat);
        buckle.rotation.x = Math.PI / 2;
        buckle.position.set(0, -0.2, 0.46);
        group.add(buckle);

        return group;
    }

    // 2. Trapeze Tote Silhouette
    function buildTrapezeBag(options = {}) {
        const group = new THREE.Group();
        const { leatherMat, hardwareMat } = createMaterials(options);

        // Main body: tapered rounded box
        const shape = new THREE.Shape();
        shape.moveTo(-1.2, -0.9);
        shape.lineTo(1.2, -0.9);
        shape.lineTo(0.9, 0.8);
        shape.lineTo(-0.9, 0.8);
        shape.closePath();

        const extrudeSettings = {
            depth: 0.9,
            bevelEnabled: true,
            bevelSegments: 4,
            steps: 2,
            bevelSize: 0.06,
            bevelThickness: 0.06
        };

        const geo = new THREE.ExtrudeGeometry(shape, extrudeSettings);
        geo.center();
        const mesh = new THREE.Mesh(geo, leatherMat);
        mesh.castShadow = true;
        mesh.receiveShadow = true;
        group.add(mesh);

        // Side Wings (Cantilever)
        [-1.0, 1.0].forEach(side => {
            const wingGeo = new THREE.ConeGeometry(0.3, 0.9, 4);
            const wing = new THREE.Mesh(wingGeo, leatherMat);
            wing.position.set(side * 0.98, 0.1, 0);
            wing.rotation.z = side * -0.3;
            wing.scale.set(0.6, 1.4, 0.8);
            group.add(wing);
        });

        // Dual Rolled Handles
        [-0.25, 0.25].forEach(zOffset => {
            const handleCurve = new THREE.CatmullRomCurve3([
                new THREE.Vector3(-0.45, 0.7, zOffset),
                new THREE.Vector3(-0.35, 1.4, zOffset),
                new THREE.Vector3(0, 1.6, zOffset),
                new THREE.Vector3(0.35, 1.4, zOffset),
                new THREE.Vector3(0.45, 0.7, zOffset)
            ]);
            const handleGeo = new THREE.TubeGeometry(handleCurve, 28, 0.045, 8, false);
            const handle = new THREE.Mesh(handleGeo, leatherMat);
            handle.castShadow = true;
            group.add(handle);

            // Metal Anchor studs
            [-0.45, 0.45].forEach(x => {
                const stud = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.04, 0.05, 16), hardwareMat);
                stud.rotation.x = Math.PI / 2;
                stud.position.set(x, 0.72, zOffset > 0 ? 0.52 : -0.52);
                group.add(stud);
            });
        });

        // Base studs
        [-0.8, 0.8].forEach(x => {
            [-0.3, 0.3].forEach(z => {
                const foot = new THREE.Mesh(new THREE.ConeGeometry(0.04, 0.04, 12), hardwareMat);
                foot.position.set(x, -0.96, z);
                foot.rotation.x = Math.PI;
                group.add(foot);
            });
        });

        return group;
    }

    // 3. Baguette Silhouette
    function buildBaguetteBag(options = {}) {
        const group = new THREE.Group();
        const { leatherMat, hardwareMat } = createMaterials(options);

        // Elongated horizontal body
        const bodyGeo = new THREE.BoxGeometry(2.3, 0.85, 0.5, 6, 4, 4);
        const body = new THREE.Mesh(bodyGeo, leatherMat);
        body.castShadow = true;
        group.add(body);

        // Flap overlapping front
        const flapGeo = new THREE.BoxGeometry(2.32, 0.55, 0.06);
        const flap = new THREE.Mesh(flapGeo, leatherMat);
        flap.position.set(0, 0.16, 0.28);
        flap.castShadow = true;
        group.add(flap);

        // Metallic GILLD architectural lock bar
        const barGeo = new THREE.BoxGeometry(0.5, 0.1, 0.05);
        const bar = new THREE.Mesh(barGeo, hardwareMat);
        bar.position.set(0, -0.06, 0.32);
        group.add(bar);

        // Fine leather shoulder strap
        const strapCurve = new THREE.CatmullRomCurve3([
            new THREE.Vector3(-1.15, 0.2, 0),
            new THREE.Vector3(-0.9, 0.9, 0),
            new THREE.Vector3(0, 1.1, 0),
            new THREE.Vector3(0.9, 0.9, 0),
            new THREE.Vector3(1.15, 0.2, 0)
        ]);
        const strap = new THREE.Mesh(new THREE.TubeGeometry(strapCurve, 24, 0.03, 8, false), leatherMat);
        group.add(strap);

        return group;
    }

    // 4. Cylinder Trunk Silhouette
    function buildCylinderBag(options = {}) {
        const group = new THREE.Group();
        const { leatherMat, hardwareMat } = createMaterials(options);

        // Cylindrical main trunk
        const trunkGeo = new THREE.CylinderGeometry(0.65, 0.65, 1.8, 36);
        const trunk = new THREE.Mesh(trunkGeo, leatherMat);
        trunk.rotation.z = Math.PI / 2;
        trunk.castShadow = true;
        group.add(trunk);

        // Perimeter wrap straps with hardware buckles
        [-0.55, 0.55].forEach(x => {
            const strapGeo = new THREE.TorusGeometry(0.67, 0.035, 12, 36);
            const strap = new THREE.Mesh(strapGeo, leatherMat);
            strap.position.set(x, 0, 0);
            strap.rotation.y = Math.PI / 2;
            group.add(strap);

            const buckle = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.12, 0.08), hardwareMat);
            buckle.position.set(x, 0.67, 0.08);
            group.add(buckle);
        });

        // Top rigid handle
        const handleCurve = new THREE.CatmullRomCurve3([
            new THREE.Vector3(-0.4, 0.66, 0),
            new THREE.Vector3(-0.25, 1.1, 0),
            new THREE.Vector3(0, 1.18, 0),
            new THREE.Vector3(0.25, 1.1, 0),
            new THREE.Vector3(0.4, 0.66, 0)
        ]);
        const handle = new THREE.Mesh(new THREE.TubeGeometry(handleCurve, 20, 0.04, 8, false), leatherMat);
        group.add(handle);

        return group;
    }

    // 5. Origami Faceted Envelope Silhouette
    function buildOrigamiBag(options = {}) {
        const group = new THREE.Group();
        const { leatherMat, hardwareMat } = createMaterials(options);

        // Faceted geometric envelope using Icosahedron / Polyhedron distortion
        const shape = new THREE.ConeGeometry(1.2, 1.4, 4);
        const mesh = new THREE.Mesh(shape, leatherMat);
        mesh.rotation.x = Math.PI;
        mesh.rotation.y = Math.PI / 4;
        mesh.scale.set(1.1, 0.8, 0.35);
        mesh.castShadow = true;
        group.add(mesh);

        // Bevelled metallic edge clasp
        const lock = new THREE.Mesh(new THREE.OctahedronGeometry(0.1), hardwareMat);
        lock.position.set(0, -0.15, 0.22);
        group.add(lock);

        // Sleek fine strap
        const curve = new THREE.CatmullRomCurve3([
            new THREE.Vector3(-0.9, 0.3, 0),
            new THREE.Vector3(-0.7, 1.2, 0),
            new THREE.Vector3(0, 1.4, 0),
            new THREE.Vector3(0.7, 1.2, 0),
            new THREE.Vector3(0.9, 0.3, 0)
        ]);
        const strap = new THREE.Mesh(new THREE.TubeGeometry(curve, 24, 0.025, 8, false), leatherMat);
        group.add(strap);

        return group;
    }

    return {
        createMaterials,
        buildBag: function(silhouette, options = {}) {
            switch ((silhouette || '').toLowerCase()) {
                case 'trapeze':
                case 'tote':
                    return buildTrapezeBag(options);
                case 'baguette':
                case 'crossbody':
                    return buildBaguetteBag(options);
                case 'cylinder':
                case 'trunk':
                    return buildCylinderBag(options);
                case 'origami':
                case 'clutch':
                    return buildOrigamiBag(options);
                case 'crescent':
                case 'shoulder':
                default:
                    return buildCrescentBag(options);
            }
        }
    };
})();
