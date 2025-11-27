import { motion } from 'framer-motion'
import { useTrainingStore } from '@store/trainingStore'
import { SessionBuilder } from '@components/builder/SessionBuilder'
import { useAudio } from '@hooks/useAudio'

export const Sidebar = () => {
  const {
    plans,
    currentPlanId,
    switchPlan,
    currentSection,
    goToSection,
    startTraining,
    updateSettings,
    isRunning,
    setInfoContext,
    builder,
  } = useTrainingStore()
  const { initAudio, audioEngine, ready } = useAudio()
  const selectedIds = builder.selectedPlans
  const visiblePlans = selectedIds.length
    ? plans.filter((p) => selectedIds.includes(p.id))
    : plans
  const currentPlan = visiblePlans.find((plan) => plan.id === currentPlanId) || plans.find((p) => p.id === currentPlanId)

  const startFromCurrent = async () => {
    if (!ready) await initAudio()
    await audioEngine.startMetronome()
    const width = typeof window !== 'undefined' ? window.innerWidth : 1200
    const rightPos = Math.max(16, width - 320 - 24)
    updateSettings({ timerVisible: true, timerPos: { left: rightPos, top: 24 } })
    startTraining()
  }

  return (
    <aside className="glass-card border-white/10 p-6 space-y-4">
      <h2
        className="text-sm uppercase tracking-[0.3em] text-gray-400 cursor-pointer hover:text-white"
        onClick={() => useTrainingStore.getState().openBuilder('plans')}
        title="Выбрать планы"
      >
        Планы
      </h2>
      <SessionBuilder />
      {visiblePlans.map((plan) => (
        <motion.button
          type="button"
          key={plan.id}
          onClick={() => {
            if (isRunning) {
              setInfoContext({ type: 'plan' })
            } else {
              switchPlan(plan.id)
            }
          }}
          onDoubleClick={async () => {
            if (currentPlanId !== plan.id) switchPlan(plan.id)
            await startFromCurrent()
          }}
          className={`w-full text-left border rounded-2xl p-4 transition ${
            plan.id === currentPlanId ? 'border-cyan-500/40 bg-cyan-500/10' : 'border-white/10 hover:bg-white/5'
          }`}
          whileHover={{ scale: 1.01 }}
        >
          <div className="flex justify-between items-center mb-2">
            <h3 className="text-lg font-semibold">{plan.name}</h3>
          </div>
          <p className="text-xs text-gray-400 uppercase tracking-[0.3em]">
            {plan.sections.length} секций • {plan.totalMin} мин
          </p>
        </motion.button>
      ))}
      {currentPlan && (
        <div className="pt-4 border-t border-white/10 space-y-3">
          <p
            className="text-xs text-gray-400 uppercase tracking-[0.3em] cursor-pointer hover:text-white"
            onClick={() => useTrainingStore.getState().openBuilder('sections')}
            title="Выбрать секции"
          >
            Секции плана
          </p>
          <div className="max-h-72 overflow-y-auto space-y-2 pr-1">
            {currentPlan.sections.map((section, idx) => {
              const isActive = idx === currentSection
              return (
                <button
                  key={idx}
                  onClick={() => {
                    if (isRunning) {
                      setInfoContext({ type: 'section', section: idx })
                    } else {
                      goToSection(idx)
                    }
                  }}
                  onDoubleClick={async () => {
                    goToSection(idx)
                    await startFromCurrent()
                  }}
                  className={`w-full text-left rounded-xl px-3 py-2 transition border ${
                    isActive
                      ? 'bg-cyan-500/15 border-cyan-500/40 text-white'
                      : 'bg-white/5 border-white/10 text-gray-300 hover:bg-white/10'
                  }`}
                >
                  <div className="flex items-center justify-between">
                    <span className="text-sm font-medium">{section.title}</span>
                    <span className="text-xs text-gray-400">{section.minutes} мин</span>
                  </div>
                </button>
              )
            })}
          </div>
        </div>
      )}
    </aside>
  )
}
