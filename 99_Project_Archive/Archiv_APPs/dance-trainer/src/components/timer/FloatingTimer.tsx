import { useEffect, useRef } from 'react'
import { useTrainingStore, selectCurrentPlan } from '@store/trainingStore'
import { TimerRing } from './TimerRing'
import { motion } from 'framer-motion'
import { Minus } from 'lucide-react'
// no need to import mmss for collapsed format

export const FloatingTimer = () => {
  const { currentSection, isRunning, remainingSeconds, currentStep, settings, updateSettings } =
    useTrainingStore()
  const currentPlan = useTrainingStore(selectCurrentPlan)

  const section = currentPlan.sections[currentSection]
  const step = section?.timeline?.[currentStep] ?? null
  const total = section ? (step?.seconds ?? section.minutes * 60) : 0

  // вычисляем позицию по умолчанию один раз (правый верхний угол)
  const defaultLeft = Math.max(16, (typeof window !== 'undefined' ? window.innerWidth : 1200) - 320 - 24)
  const defaultTop = 24
  const pos = settings.timerPos ?? { left: defaultLeft, top: defaultTop }

  // drag logic
  const dragging = useRef(false)
  const shift = useRef({ x: 0, y: 0 })

  useEffect(() => {
    const onMove = (e: PointerEvent) => {
      if (!dragging.current) return
      const left = e.clientX - shift.current.x
      const top = e.clientY - shift.current.y
      // простые границы
      const margin = 8
      const maxLeft = (typeof window !== 'undefined' ? window.innerWidth : 1200) - 320 - margin
      const maxTop = (typeof window !== 'undefined' ? window.innerHeight : 800) - 260 - margin
      const clampedLeft = Math.max(margin, Math.min(maxLeft, left))
      const clampedTop = Math.max(margin, Math.min(maxTop, top))
      updateSettings({ timerPos: { left: clampedLeft, top: clampedTop } })
    }
    const onUp = () => {
      dragging.current = false
      window.removeEventListener('pointermove', onMove)
      window.removeEventListener('pointerup', onUp)
    }
    const onDown = (e: PointerEvent) => {
      dragging.current = true
      shift.current = { x: e.clientX - pos.left, y: e.clientY - pos.top }
      window.addEventListener('pointermove', onMove)
      window.addEventListener('pointerup', onUp)
    }
    const handle = document.getElementById('floating-timer-handle')
    handle?.addEventListener('pointerdown', onDown)
    return () => handle?.removeEventListener('pointerdown', onDown)
  }, [pos.left, pos.top, updateSettings])

  const collapsedTime = (() => {
    const mins = Math.floor(remainingSeconds / 60)
    const secs = Math.floor(remainingSeconds % 60)
    return mins > 0 ? `${mins}:${secs.toString().padStart(2, '0')}` : secs.toString().padStart(2, '0')
  })()

  if (!settings.timerVisible) {
    return (
      <button
        className="fixed z-50 top-6 right-4 sm:right-10 md:right-40 lg:right-56 xl:right-72 glass-card border-cyan-500/30 px-4 py-2 text-xs text-white rounded-full hover:bg-white/10 flex items-center gap-2"
        onClick={() => updateSettings({ timerVisible: true })}
        title="Развернуть таймер"
      >
        <span>Увеличить таймер</span>
        <span className="px-2 py-0.5 rounded-full bg-white/10 font-mono">{collapsedTime}</span>
      </button>
    )
  }

  if (!section || !isRunning) {
    return null
  }

  return (
    <motion.div
      className="fixed z-50"
      style={{ left: pos.left, top: pos.top }}
      initial={{ opacity: 0, scale: 0.98 }}
      animate={{ opacity: 1, scale: 1 }}
      exit={{ opacity: 0, scale: 0.98 }}
    >
      <div className="glass-card border-cyan-500/30 w-[320px] p-6">
        <div className="text-center mb-4">
          <div
            id="floating-timer-handle"
            className="text-xs uppercase tracking-[0.35em] text-cyan-400 cursor-move select-none"
            title="Перетащите, чтобы переместить"
          >
            Секция {currentSection + 1} • {section.minutes} мин
          </div>
          <h2 className="text-2xl font-semibold text-white mt-2">
            {step?.label ?? section.title}
          </h2>
          {step?.detail && <p className="text-sm text-gray-400 mt-1">{step.detail}</p>}
          <button
            className="absolute top-3 right-3 text-gray-300 hover:text-white"
            onClick={() => {
              const width = typeof window !== 'undefined' ? window.innerWidth : 1200
              const rightPos = Math.max(16, width - 320 - 24)
              updateSettings({ timerVisible: false, timerPos: { left: rightPos, top: 24 } })
            }}
            title="Свернуть таймер"
          >
            <Minus className="w-4 h-4" />
          </button>
        </div>
        <TimerRing key={`${currentSection}-${currentStep}`} remaining={remainingSeconds} totalSeconds={total} />
      </div>
    </motion.div>
  )
}
