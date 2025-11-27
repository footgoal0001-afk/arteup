import { Canvas } from '@react-three/fiber'
import { Cylinder, Sphere, Line } from '@react-three/drei'

const Skeleton = () => (
  <group>
    <Cylinder position={[0, 1.5, 0]} args={[0.3, 0.4, 1.5]} rotation={[Math.PI / 2, 0, 0]}>
      <meshStandardMaterial color="#4B5563" />
    </Cylinder>
    <Sphere position={[0, 2.3, 0]} args={[0.2]}>
      <meshStandardMaterial color="#6B7280" />
    </Sphere>
    <group>
      <Cylinder position={[-0.6, 1.5, 0]} args={[0.08, 0.08, 0.8]} rotation={[0, 0, Math.PI / 4]}>
        <meshStandardMaterial color="#9CA3AF" />
      </Cylinder>
      <Cylinder position={[0.6, 1.5, 0]} args={[0.08, 0.08, 0.8]} rotation={[0, 0, -Math.PI / 4]}>
        <meshStandardMaterial color="#9CA3AF" />
      </Cylinder>
    </group>
    <group>
      <Cylinder position={[-0.2, 0.5, 0]} args={[0.1, 0.1, 1.2]} rotation={[0.2, 0, 0]}>
        <meshStandardMaterial color="#9CA3AF" />
      </Cylinder>
      <Cylinder position={[0.2, 0.5, 0]} args={[0.1, 0.1, 1.2]} rotation={[-0.2, 0, 0]}>
        <meshStandardMaterial color="#9CA3AF" />
      </Cylinder>
    </group>
  </group>
)

export const BodyVisualization = () => (
  <div className="w-full h-96 bg-gray-900 rounded-2xl overflow-hidden">
    <Canvas camera={{ position: [0, 2, 5], fov: 50 }}>
      <ambientLight intensity={0.5} />
      <pointLight position={[10, 10, 10]} />
      <Skeleton />
      <Line points={[[-2, 0, 0], [2, 0, 0]]} color="#3B82F6" lineWidth={2} />
      <Line points={[[0, -1, 0], [0, 3, 0]]} color="#3B82F6" lineWidth={2} />
    </Canvas>
  </div>
)
