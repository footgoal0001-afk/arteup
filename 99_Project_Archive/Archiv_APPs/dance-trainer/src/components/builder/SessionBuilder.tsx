import { useMemo, useState } from 'react'
import { createPortal } from 'react-dom'
import { useTrainingStore } from '@store/trainingStore'

export const SessionBuilder = () => {
  const {
    builder,
    plans,
    togglePlanInBuilder,
    toggleSectionInBuilder,
    toggleStepInBuilder,
    closeBuilder,
    resetBuilder,
    currentSection,
  } = useTrainingStore()

  const [activePlanId, setActivePlanId] = useState(builder.selectedPlans[0] ?? plans[0].id)
  const activePlan = useMemo(() => plans.find((p) => p.id === activePlanId) ?? plans[0], [plans, activePlanId])
  const selectedSections = new Set(builder.sections[activePlan.id] ?? [])
  const stepsMap = builder.steps[activePlan.id] ?? {}
  const sectionsCount = selectedSections.size

  if (!builder.openPanel) return null

  const Dot = ({ on, disabled }: { on: boolean; disabled?: boolean }) => (
    <span
      className={`inline-block w-4 h-4 rounded-full border mr-2 align-middle ${
        on ? 'bg-green-400 border-green-400' : disabled ? 'opacity-30 border-white/30' : 'border-white/60'
      }`}
    />
  )

  const containerWidth = builder.openPanel === 'sections' ? 'max-w-[1200px]' : builder.openPanel === 'steps' ? 'max-w-[800px]' : 'max-w-[640px]'

  return createPortal(
    <div className="fixed inset-0 z-[120]">
      <div className="absolute inset-0 bg-black/50" onClick={closeBuilder} />
      <div className="absolute inset-0 flex items-start md:items-center justify-center p-4">
        <div className={`relative w-full ${containerWidth} glass-card border-white/10 p-6 max-h-[85vh] overflow-y-auto`}>
        <div className="flex items-center justify-between mb-4">
          <h2 className="text-xl font-semibold text-white">
            {builder.openPanel === 'plans' && 'Выбор планов'}
            {builder.openPanel === 'sections' && 'Выбор секций плана'}
            {builder.openPanel === 'steps' && 'Выбор упражнений (микро‑этапов)'}
          </h2>
          <div className="text-xs text-gray-300">
            {builder.openPanel === 'plans' && 'Можно выбрать до 2 планов'}
            {builder.openPanel === 'sections' && 'Выберите 5–6 секций'}
            {builder.openPanel === 'steps' && 'Отметьте упражнения в пределах длительности секции'}
          </div>
        </div>

        <div className={`grid gap-4 ${builder.openPanel === 'sections' ? 'md:grid-cols-2 xl:grid-cols-3' : ''}`}>
          {builder.openPanel === 'plans' && (
            <div className="space-y-2 md:col-span-3">
              <div className="text-sm uppercase tracking-widest text-gray-400">Планы</div>
              {plans.map((plan) => {
                const on = builder.selectedPlans.includes(plan.id)
                const disabled = !on && builder.selectedPlans.length >= 2
                return (
                  <button
                    key={plan.id}
                    className={`w-full text-left rounded-xl px-3 py-2 border transition ${
                      on ? 'border-green-400/40 bg-green-400/10 text-white' : 'border-white/10 hover:bg-white/5 text-gray-200'
                    }`}
                    onClick={() => {
                      togglePlanInBuilder(plan.id)
                      setActivePlanId(plan.id)
                    }}
                    disabled={disabled}
                  >
                    <Dot on={on} disabled={disabled} />
                    <span className="font-medium">{plan.name}</span>
                  </button>
                )
              })}
            </div>
          )}

          {builder.openPanel === 'sections' && (
            <div className="space-y-2 md:col-span-3">
              <div className="flex items-center justify-between">
                <div className="text-sm uppercase tracking-widest text-gray-400">Секции выбранного плана</div>
                <div className="text-xs text-gray-300">Выбрано: {sectionsCount} секций (5–6)</div>
              </div>
              {(() => {
                const base = activePlan.sections
                const need = Math.max(0, 20 - base.length)
                const extra = Array.from({ length: need }).map((_, i) => ({
                  title: `Drill ${base.length + i + 1}`,
                  minutes: 3,
                }))
                const display = [...base, ...extra]
                return (
                  <div className="grid md:grid-cols-2 xl:grid-cols-3 gap-3">
                    {display.map((sec, idx) => {
                      const on = selectedSections.has(idx)
                      return (
                        <div key={idx} className={`rounded-xl border ${on ? 'border-green-400/40 bg-green-400/5' : 'border-white/10'}`}>
                          <button
                            className="w-full text-left px-3 py-2 flex items-center justify-between"
                            onClick={() => toggleSectionInBuilder(activePlan.id, idx)}
                          >
                            <span>
                              <Dot on={on} />
                              <span className="font-medium text-white">{sec.title}</span>
                            </span>
                            <span className="text-xs text-gray-400">{sec.minutes} мин</span>
                          </button>
                        </div>
                      )
                    })}
                  </div>
                )
              })()}
            </div>
          )}

          {builder.openPanel === 'steps' && (
            <div className="space-y-2 md:col-span-3">
              <div className="text-sm uppercase tracking-widest text-gray-400">Упражнения текущей секции</div>
              <div className="grid md:grid-cols-2 gap-3">
                {(activePlan.sections || []).map((sec, idx) => (
                  <div key={idx} className={`rounded-xl border ${idx === currentSection ? 'border-cyan-400/40' : 'border-white/10 opacity-50'}`}>
                    <div className="px-3 py-2 text-sm text-white">{sec.title}</div>
                    {idx === currentSection && sec.timeline && (
                      <div className="px-3 pb-3 space-y-1">
                        {sec.timeline.map((st, sIdx) => {
                          const chosen = new Set(stepsMap[idx] ?? [])
                          const stepOn = chosen.has(sIdx)
                          const currentSec = Array.from(chosen).reduce(
                            (sum, i) => sum + (sec.timeline?.[i]?.seconds ?? 0),
                            0,
                          )
                          const disabled = !stepOn && currentSec + (st.seconds || 0) > (sec.minutes || 0) * 60
                          return (
                            <button
                              key={sIdx}
                              className={`w-full text-left text-xs rounded-lg px-2 py-1 transition ${
                                stepOn ? 'bg-green-500/20 text-white' : 'hover:bg-white/5 text-gray-300'
                              } ${disabled ? 'opacity-40 cursor-not-allowed' : ''}`}
                              onClick={() => toggleStepInBuilder(activePlan.id, idx, sIdx)}
                              disabled={disabled}
                            >
                              <Dot on={stepOn} disabled={disabled} /> {st.label}
                              <span className="ml-2 text-gray-400">{st.seconds} с</span>
                            </button>
                          )
                        })}
                      </div>
                    )}
                  </div>
                ))}
              </div>
            </div>
          )}
        </div>

        <div className="mt-6 flex items-center justify-between">
          <button className="px-3 py-2 rounded-lg bg-white/10 hover:bg-white/15" onClick={resetBuilder}>
            Сбросить
          </button>
          <div className="text-xs text-gray-400">Выберите: до 2 планов; 5–6 секций; упражнения в пределах секции</div>
          <button className="px-3 py-2 rounded-lg bg-cyan-600 hover:bg-cyan-500" onClick={closeBuilder}>
            Готово
          </button>
        </div>
        </div>
      </div>
    </div>,
    document.body,
  )
}
