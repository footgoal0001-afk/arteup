import { useCallback, useEffect, useRef, useState } from 'react'
import { motion } from 'framer-motion'
import { Play, Pause, RotateCcw } from 'lucide-react'
import { Button, ProgressBar } from '@components/ui'
import { FloatingTimer, MetronomeVisual } from '@components/timer'
import { MusicControls } from '@components/layout/MusicControls'
import { useTrainingStore, selectCurrentPlan } from '@store/trainingStore'
import { useAudio } from '@hooks/useAudio'
import { mmss } from '@utils/helpers'

export const Training = () => {
  const {
    plans,
    currentPlanId,
    currentSection,
    currentStep,
    remainingSeconds,
    isRunning,
    settings,
    startTraining,
    pauseTraining,
    resetTraining,
    switchPlan,
    goToStep,
    updateSettings,
    infoContext,
    isRunning: runningNow,
    setInfoContext,
  } = useTrainingStore()
  const currentPlan = useTrainingStore(selectCurrentPlan)
  const { ready, initAudio, audioEngine } = useAudio()

  const section = currentPlan.sections[currentSection]
  const lastCountdownBeepRef = useRef(-1)
  const stepsListRef = useRef<HTMLDivElement | null>(null)
  const [userBrowsingSteps, setUserBrowsingSteps] = useState(false)
  const snapBackTimer = useRef<number | null>(null)
  useEffect(() => {
    if (!section) return
    document.title = `${section.title} • Nano OffBeat`
    return () => {
      document.title = 'Dance Trainer • Nano OffBeat'
    }
  }, [section])

  useEffect(() => {
    if (!isRunning) return

    const interval = setInterval(() => {
      const {
        isRunning: running,
        remainingSeconds: seconds,
        setRemainingSeconds,
        completeStep,
      } = useTrainingStore.getState()

      if (!running) return

      if (seconds > 1) {
        setRemainingSeconds(seconds - 1)
      } else {
        completeStep()
      }
    }, 1000)

    return () => clearInterval(interval)
  }, [isRunning, currentPlanId, currentSection, currentStep])

  useEffect(() => {
    if (!isRunning || !settings.soundOn) return
    const seconds = remainingSeconds
    if (seconds > 0 && seconds <= 3) {
      if (lastCountdownBeepRef.current !== seconds) {
        const freq = seconds === 1 ? 1200 : seconds === 2 ? 980 : 840
        const duration = seconds === 1 ? 0.24 : 0.16
        const volume = seconds === 1 ? 0.65 : 0.45
        audioEngine.playTick({ frequency: freq, duration, volume }).catch(() => {})
        lastCountdownBeepRef.current = seconds
      }
    } else if (seconds > 3) {
      lastCountdownBeepRef.current = -1
    }
  }, [isRunning, settings.soundOn, remainingSeconds, audioEngine])

  const startNow = async () => {
    if (!ready) {
      await initAudio()
    }
    await audioEngine.startMetronome()
    const width = typeof window !== 'undefined' ? window.innerWidth : 1200
    const rightPos = Math.max(16, width - 320 - 24)
    updateSettings({ timerVisible: true, timerPos: { left: rightPos, top: 24 } })
    startTraining()
  }

  const scrollActiveToTop = useCallback((behavior: ScrollBehavior = 'auto') => {
    const container = stepsListRef.current
    if (!container) return
    const activeEl = container.querySelector('[data-active="true"]') as HTMLElement | null
    if (!activeEl) return
    const containerRect = container.getBoundingClientRect()
    const activeRect = activeEl.getBoundingClientRect()
    const top = activeRect.top - containerRect.top + container.scrollTop
    container.scrollTo({ top, behavior })
  }, [])

  useEffect(() => {
    if (!userBrowsingSteps) {
      scrollActiveToTop('auto')
    }
  }, [currentStep, currentSection, scrollActiveToTop, userBrowsingSteps])

  const handleUserBrowse = useCallback(() => {
    setUserBrowsingSteps(true)
    if (snapBackTimer.current) window.clearTimeout(snapBackTimer.current)
    snapBackTimer.current = window.setTimeout(() => {
      setUserBrowsingSteps(false)
      scrollActiveToTop('smooth')
    }, 3000)
  }, [scrollActiveToTop])

  // Section remaining timer (counts down for the whole section)
  const sectionTotalSeconds = (() => {
    if (!section) return 0
    if (section.timeline && section.timeline.length) {
      return section.timeline.reduce((s, t) => s + (t.seconds || 0), 0)
    }
    return section.minutes * 60
  })()

  const sectionElapsedSeconds = (() => {
    if (!section) return 0
    let elapsed = 0
    if (section.timeline && section.timeline.length) {
      for (let i = 0; i < currentStep; i++) elapsed += section.timeline[i]?.seconds || 0
      const currentDur = section.timeline[currentStep]?.seconds || 0
      elapsed += Math.max(0, currentDur - remainingSeconds)
    } else {
      const currentDur = section.minutes * 60
      elapsed += Math.max(0, currentDur - remainingSeconds)
    }
    return elapsed
  })()
  const sectionRemaining = Math.max(0, Math.round(sectionTotalSeconds - sectionElapsedSeconds))

  return (
    <div className={`space-y-6 ${settings.darkRoom ? 'dark-room' : ''}`}>
      <FloatingTimer />

      <motion.section
        className="glass-card border-white/10 p-8"
        initial={{ opacity: 0, y: 20 }}
        animate={{ opacity: 1, y: 0 }}
      >
        <div className="flex flex-wrap gap-4 items-start justify-between">
          <div>
            <p className="text-xs uppercase tracking-[0.35em] text-cyan-400">
              {currentPlan.name}
            </p>
            <h2 className="text-3xl font-semibold text-white mt-2">{section?.title ?? '—'}</h2>
            <p className="text-sm text-gray-400 mt-1">
              Секция {currentSection + 1} из {currentPlan.sections.length} • {mmss(sectionRemaining)}
            </p>
          </div>
          <div className="flex gap-2">
            {(useTrainingStore.getState().builder.selectedPlans.length
              ? plans.filter((p) => useTrainingStore.getState().builder.selectedPlans.includes(p.id))
              : plans
            ).map((plan) => (
              <Button
                key={plan.id}
                variant={plan.id === currentPlanId ? 'primary' : 'secondary'}
                onClick={() => {
                  if (runningNow) {
                    setInfoContext({ type: 'plan' })
                  } else {
                    switchPlan(plan.id)
                  }
                }}
              >
                {plan.name.split('(')[0].trim()}
              </Button>
            ))}
          </div>
        </div>

        {(() => {
          // Compute plan-wide remaining time and progress
          const totalPlanSeconds = currentPlan.sections.reduce((sum, sec) => {
            if (sec.timeline && sec.timeline.length) {
              return sum + sec.timeline.reduce((s, t) => s + (t.seconds || 0), 0)
            }
            return sum + sec.minutes * 60
          }, 0)

          const sectionTotal = (secIdx: number) => {
            const sec = currentPlan.sections[secIdx]
            if (!sec) return 0
            if (sec.timeline && sec.timeline.length) {
              return sec.timeline.reduce((s, t) => s + (t.seconds || 0), 0)
            }
            return sec.minutes * 60
          }

          const currentStepDuration = section
            ? section.timeline?.[currentStep]?.seconds ?? section.minutes * 60
            : 0

          let elapsed = 0
          // completed sections
          for (let i = 0; i < currentSection; i++) elapsed += sectionTotal(i)
          // previous steps within current section
          if (section?.timeline && section.timeline.length) {
            for (let i = 0; i < currentStep; i++) elapsed += section.timeline[i]?.seconds || 0
          }
          // time within current step
          elapsed += Math.max(0, (currentStepDuration || 0) - remainingSeconds)

          const planRemaining = Math.max(0, Math.round(totalPlanSeconds - elapsed))
          const planProgress = Math.min(100, Math.max(0, Math.round((elapsed / Math.max(1, totalPlanSeconds)) * 100)))

          return (
            <div className="grid md:grid-cols-[1.4fr_1fr] gap-6 mt-6">
              <div className="glass-card border-white/5 p-6">
                <div className="flex flex-wrap items-center justify-between gap-4">
                  <div>
                    <span className="text-xs uppercase tracking-[0.35em] text-gray-400">Осталось времени (план)</span>
                    <div className="text-6xl font-bold mt-2">{mmss(planRemaining)}</div>
                  </div>
                  <div className="flex gap-2">
                    {!isRunning ? (
                      <Button size="lg" onClick={startNow}>
                        <Play className="w-5 h-5 mr-2" />Старт
                      </Button>
                    ) : (
                      <Button
                        size="lg"
                        variant="secondary"
                        onClick={async () => {
                          await audioEngine.stopMetronome()
                          pauseTraining()
                        }}
                      >
                        <Pause className="w-5 h-5 mr-2" />Пауза
                      </Button>
                    )}
                    <Button
                      variant="ghost"
                      onClick={async () => {
                        await audioEngine.stopMetronome()
                        resetTraining()
                      }}
                    >
                      <RotateCcw className="w-4 h-4 mr-2" />Сброс
                    </Button>
                  </div>
                </div>

                <div className="mt-6">
                  <ProgressBar value={planProgress} />
                  <div className="flex justify-between text-xs text-gray-400 mt-2">
                    <span>Прогресс плана</span>
                    <span>{planProgress}%</span>
                  </div>
                </div>
              </div>

              <MusicControls />
            </div>
          )
        })()}
      </motion.section>

      {section?.metronome && <MetronomeVisual />}

      <section className="grid md:grid-cols-2 gap-6">
        <div className="glass-card border-white/10 p-6">
          <h3
            className="text-lg font-semibold text-white cursor-pointer hover:text-cyan-300"
            onClick={() => useTrainingStore.getState().openBuilder('steps')}
            title="Выбрать упражнения"
          >
            Микро-этапы
          </h3>
          <div
            ref={stepsListRef}
            onWheel={handleUserBrowse}
            onTouchStart={handleUserBrowse}
            onPointerDown={handleUserBrowse}
            className="mt-3 max-h-64 overflow-y-auto space-y-2"
          >
            {section?.timeline?.map((item, index) => {
              const isActive = index === currentStep
              return (
                <div
                  key={index}
                  onClick={() => {
                    if (runningNow) {
                      setInfoContext({ type: 'step', section: currentSection, step: index })
                    } else {
                      goToStep(index)
                    }
                  }}
                  onDoubleClick={() => {
                    goToStep(index)
                    void startNow()
                  }}
                  data-active={isActive ? 'true' : undefined}
                  className={`flex items-center justify-between rounded-xl px-4 py-3 text-sm transition ${
                    isActive ? 'bg-cyan-500/15 border border-cyan-500/40' : 'bg-white/5 border border-white/5'
                  }`}
                >
                  <div>
                    <div className="font-medium text-white">{item.label}</div>
                    {item.detail && <div className="text-xs text-gray-400">{item.detail}</div>}
                  </div>
                  <span className="text-cyan-300 font-mono">{item.seconds} с</span>
                </div>
              )
            })}
          </div>
        </div>

        <div className="glass-card border-white/10 p-6">
          {(() => {
            let title = 'Технические подсказки'
            let lines: string[] = []

            if (infoContext.type === 'plan') {
              title = 'Стратегия плана'
              lines = [
                `${currentPlan.sections.length} секций • ${currentPlan.totalMin} мин`,
                'Сфокусируйтесь на качестве в начале, затем на скорости',
              ]
              // Добавим названия первых секций как обзор
              lines = lines.concat(
                currentPlan.sections.slice(0, 5).map((s, i) => `${i + 1}. ${s.title} — ${s.minutes} мин`),
              )
            } else if (infoContext.type === 'section') {
              title = 'Описание секции'
              const s = currentPlan.sections[infoContext.section ?? currentSection]
              lines = s?.details?.length ? s.details : s?.cues ?? []
            } else if (infoContext.type === 'step') {
              title = 'Описание упражнения'
              const s = currentPlan.sections[infoContext.section ?? currentSection]
              const st = s?.timeline?.[infoContext.step ?? currentStep]
              lines = []
              if (st?.detail) lines.push(st.detail)
              if (st?.seconds) lines.push(`Время: ${st.seconds} сек`)
              if (s?.title) lines.push(`Секция: ${s.title}`)
            }

            return (
              <>
                <h3 className="text-lg font-semibold text-white">{title}</h3>
                <ul className="mt-3 space-y-2">
                  {lines.map((text, index) => (
                    <li key={index} className="flex gap-3 text-sm text-gray-300">
                      <span className="w-2 h-2 bg-cyan-500 rounded-full mt-2" />
                      <span>{text}</span>
                    </li>
                  ))}
                </ul>
              </>
            )
          })()}
        </div>
      </section>
    </div>
  )
}
