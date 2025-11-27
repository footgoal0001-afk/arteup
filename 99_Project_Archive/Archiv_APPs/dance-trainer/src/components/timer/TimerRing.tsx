import { motion } from 'framer-motion'

type TimerRingProps = {
  remaining: number
  totalSeconds: number
}

const RADIUS = 90
const CIRCUMFERENCE = 2 * Math.PI * RADIUS

const START_GRADIENT = { from: '#34d399', to: '#16a34a' }
const END_GRADIENT = { from: '#f97316', to: '#ef4444' }
const ALARM_COLOR = '#ff3b30' // ярко-красный в конце

function hexToRgb(hex: string) {
  const normalized = hex.replace('#', '')
  const value = parseInt(normalized, 16)
  return {
    r: (value >> 16) & 255,
    g: (value >> 8) & 255,
    b: value & 255,
  }
}

function blendColor(fromHex: string, toHex: string, t: number) {
  const clamped = Math.max(0, Math.min(1, t))
  const from = hexToRgb(fromHex)
  const to = hexToRgb(toHex)
  const mix = (start: number, end: number) => Math.round(start + (end - start) * clamped)
  const r = mix(from.r, to.r)
  const g = mix(from.g, to.g)
  const b = mix(from.b, to.b)
  return `rgb(${r}, ${g}, ${b})`
}

export const TimerRing = ({ remaining, totalSeconds }: TimerRingProps) => {
  const ratio = totalSeconds ? Math.max(0, Math.min(1, remaining / totalSeconds)) : 0
  const progressSpent = 1 - ratio
  let gradientStart = blendColor(START_GRADIENT.from, END_GRADIENT.from, progressSpent)
  let gradientEnd = blendColor(START_GRADIENT.to, END_GRADIENT.to, progressSpent)
  // В последней фазе делаем дугу ярко-красной целиком
  if (ratio <= 0.1) {
    gradientStart = ALARM_COLOR
    gradientEnd = ALARM_COLOR
  }
  const dash = CIRCUMFERENCE * ratio

  return (
    <div className="relative w-52 h-52 mx-auto">
      <svg className="w-full h-full" viewBox="0 0 220 220">
        <defs>
          <linearGradient id="timerGradient" x1="1" y1="0" x2="0" y2="1">
            <stop offset="0%" stopColor={gradientStart} />
            <stop offset="100%" stopColor={gradientEnd} />
          </linearGradient>
        </defs>
        <circle
          cx="110"
          cy="110"
          r={RADIUS}
          stroke="rgba(148,163,184,0.2)"
          strokeWidth="18"
          fill="transparent"
        />
        <motion.circle
          cx="110"
          cy="110"
          r={RADIUS}
          stroke="url(#timerGradient)"
          strokeWidth="18"
          strokeLinecap="round"
          fill="transparent"
          // показываем дугу длиной, пропорциональной оставшемуся времени
          strokeDasharray={`${dash} ${CIRCUMFERENCE}`}
          style={{
            // поворот на 180°: старт сверху корректно, убывание по часовой стрелке
            transform: 'rotate(90deg) scale(-1, 1)',
            transformOrigin: '50% 50%',
            strokeDashoffset: 0,
          }}
          // обновляется покадрово за счёт ре-рендера по изменению remaining
        />
      </svg>
      <div className="absolute inset-0 flex items-center justify-center">
        <span className="text-6xl font-bold tracking-tight">
          {remaining.toString().padStart(2, '0')}
        </span>
      </div>
    </div>
  )
}
