import { create } from 'zustand'
import { persist } from 'zustand/middleware'
import { CHA_PLAN, RUMBA_PLAN, SAMBA_PLAN, PASO_PLAN, JIVE_PLAN } from '@utils/constants'
import type { Achievement, DancePlan, TrainingSession, TrainingSettings } from '@utils/types'

const plans: DancePlan[] = [CHA_PLAN, RUMBA_PLAN, SAMBA_PLAN, PASO_PLAN, JIVE_PLAN]

export type PlanId = 'cha' | 'rumba' | 'samba' | 'paso' | 'jive'

const findPlan = (id: PlanId) => {
  const plan = plans.find((item) => item.id === id)
  if (!plan) {
    throw new Error(`Plan ${id} not found`)
  }
  return plan
}

const clampTime = (value: number, fallback = 0) => (value >= 0 ? value : fallback)

const getSectionDuration = (plan: DancePlan, sectionIndex: number, stepIndex: number) => {
  const section = plan.sections[sectionIndex]
  if (!section) return 0
  const step = section.timeline?.[stepIndex]
  return step?.seconds ?? section.minutes * 60
}

const BASE_PLAN_ID: PlanId = 'cha'
const initialPlan = findPlan(BASE_PLAN_ID)
const initialSection = 0
const initialStep = 0
const initialSeconds = getSectionDuration(initialPlan, initialSection, initialStep)

interface TrainingState {
  plans: DancePlan[]
  currentPlanId: PlanId
  currentSection: number
  currentStep: number
  remainingSeconds: number
  isRunning: boolean
  progress: number
  settings: TrainingSettings
  achievements: Achievement[]
  history: TrainingSession[]
  infoContext: { type: 'plan' | 'section' | 'step'; section?: number; step?: number }

  builder: {
    openPanel: 'plans' | 'sections' | 'steps' | null
    selectedPlans: PlanId[]
    sections: Partial<Record<PlanId, number[]>>
    steps: Partial<Record<PlanId, Record<number, number[]>>>
  }

  switchPlan: (planId: PlanId) => void
  goToSection: (sectionIndex: number) => void
  goToStep: (stepIndex: number) => void
  setInfoContext: (ctx: { type: 'plan' | 'section' | 'step'; section?: number; step?: number }) => void
  openBuilder: (panel: 'plans' | 'sections' | 'steps') => void
  closeBuilder: () => void
  togglePlanInBuilder: (planId: PlanId) => void
  toggleSectionInBuilder: (planId: PlanId, sectionIndex: number) => void
  toggleStepInBuilder: (planId: PlanId, sectionIndex: number, stepIndex: number) => void
  resetBuilder: () => void
  startTraining: () => void
  pauseTraining: () => void
  resetTraining: () => void
  completeStep: () => void
  completeSection: () => void
  setRemainingSeconds: (value: number) => void
  updateSettings: (settings: Partial<TrainingSettings>) => void
  addSession: (session: TrainingSession) => void
  unlockAchievement: (achievement: Achievement) => void
}

const defaultSettings: TrainingSettings = {
  soundOn: true,
  musicOn: false,
  darkRoom: false,
  metroOn: true,
  bpm: 100,
  musicVolume: 0.7,
  timerVisible: true,
  timerPos: undefined,
}

export const useTrainingStore = create<TrainingState>()(
  persist(
    (set, get) => ({
      plans,
      currentPlanId: BASE_PLAN_ID,
      currentSection: initialSection,
      currentStep: initialStep,
      remainingSeconds: initialSeconds,
      isRunning: false,
      progress: 0,
      settings: defaultSettings,
      achievements: [],
      history: [],
      infoContext: { type: 'section', section: initialSection },
      builder: {
        openPanel: null,
        selectedPlans: [],
        sections: {},
        steps: {},
      },
      setInfoContext: (ctx) => set({ infoContext: ctx }),

      openBuilder: (panel) => set((state) => ({ builder: { ...state.builder, openPanel: panel } })),
      closeBuilder: () => set((state) => ({ builder: { ...state.builder, openPanel: null } })),
      resetBuilder: () =>
        set((state) => ({ builder: { ...state.builder, selectedPlans: [], sections: {}, steps: {} } })),

      togglePlanInBuilder: (planId) =>
        set((state) => {
          const selected = state.builder.selectedPlans.slice()
          const idx = selected.indexOf(planId)
          if (idx >= 0) {
            selected.splice(idx, 1)
            const sections = { ...state.builder.sections }
            const steps = { ...state.builder.steps }
            delete sections[planId]
            delete steps[planId]
            return { builder: { ...state.builder, selectedPlans: selected, sections, steps } }
          }
          if (selected.length >= 2) return state // ограничение: не более 2 планов
          selected.push(planId)
          return { builder: { ...state.builder, selectedPlans: selected } }
        }),

      toggleSectionInBuilder: (planId, sectionIndex) =>
        set((state) => {
          const selected = new Set(state.builder.sections[planId] ?? [])
          const already = selected.has(sectionIndex)
          if (already) {
            selected.delete(sectionIndex)
            return {
              builder: {
                ...state.builder,
                sections: { ...state.builder.sections, [planId]: Array.from(selected) },
              },
            }
          }
          // ограничение: не более 6 секций
          if (selected.size >= 6) return state
          selected.add(sectionIndex)
          return {
            builder: {
              ...state.builder,
              sections: { ...state.builder.sections, [planId]: Array.from(selected) },
            },
          }
        }),

      toggleStepInBuilder: (planId, sectionIndex, stepIndex) =>
        set((state) => {
          const plan = findPlan(planId)
          const section = plan.sections[sectionIndex]
          const maxSeconds = (section?.minutes ?? 0) * 60
          const stepsMap = { ...(state.builder.steps[planId] ?? {}) }
          const selected = new Set(stepsMap[sectionIndex] ?? [])
          const stepSeconds = section?.timeline?.[stepIndex]?.seconds ?? 0
          if (selected.has(stepIndex)) {
            selected.delete(stepIndex)
          } else {
            const currentSec = Array.from(selected).reduce(
              (sum, idx) => sum + (section?.timeline?.[idx]?.seconds ?? 0),
              0,
            )
            if (currentSec + stepSeconds > maxSeconds) return state // переполнение — игнор
            selected.add(stepIndex)
          }
          stepsMap[sectionIndex] = Array.from(selected)
          return { builder: { ...state.builder, steps: { ...state.builder.steps, [planId]: stepsMap } } }
        }),

      switchPlan: (planId) => {
        const plan = findPlan(planId)
        const sectionIndex = 0
        const stepIndex = 0
        const stepDuration = getSectionDuration(plan, sectionIndex, stepIndex)
        set({
          currentPlanId: planId,
          currentSection: sectionIndex,
          currentStep: stepIndex,
          remainingSeconds: stepDuration,
          progress: 0,
          isRunning: false,
          infoContext: { type: 'plan' },
        })
      },

      goToSection: (sectionIndex) => {
        const state = get()
        const plan = findPlan(state.currentPlanId)
        const idx = Math.max(0, Math.min(plan.sections.length - 1, sectionIndex))
        const stepDuration = getSectionDuration(plan, idx, 0)
        set({
          currentSection: idx,
          currentStep: 0,
          remainingSeconds: stepDuration,
          isRunning: false,
          progress: Math.round((idx / plan.sections.length) * 100),
          infoContext: { type: 'section', section: idx },
        })
      },

      goToStep: (stepIndex) => {
        const state = get()
        const plan = findPlan(state.currentPlanId)
        const section = plan.sections[state.currentSection]
        const stepsLen = section?.timeline?.length ?? 0
        const idx = Math.max(0, Math.min(stepsLen - 1, stepIndex))
        const duration = getSectionDuration(plan, state.currentSection, idx)
        set({ currentStep: idx, remainingSeconds: duration, isRunning: false, infoContext: { type: 'step', section: state.currentSection, step: idx } })
      },

      startTraining: () => set({ isRunning: true }),
      pauseTraining: () => set({ isRunning: false }),

      resetTraining: () => {
        const plan = findPlan(get().currentPlanId)
        const stepDuration = getSectionDuration(plan, 0, 0)
        set({
          currentSection: 0,
          currentStep: 0,
          remainingSeconds: stepDuration,
          isRunning: false,
          progress: 0,
        })
      },

      completeStep: () => {
        const state = get()
        const plan = findPlan(state.currentPlanId)
        const section = plan.sections[state.currentSection]
        const nextStep = state.currentStep + 1

        if (section?.timeline && nextStep < section.timeline.length) {
          const duration = clampTime(section.timeline[nextStep].seconds, getSectionDuration(plan, state.currentSection, nextStep))
          set({ currentStep: nextStep, remainingSeconds: duration })
        } else {
          state.completeSection()
        }
      },

      completeSection: () => {
        const state = get()
        const plan = findPlan(state.currentPlanId)
        const nextSection = state.currentSection + 1

        if (nextSection < plan.sections.length) {
          const stepDuration = getSectionDuration(plan, nextSection, 0)
          set({
            currentSection: nextSection,
            currentStep: 0,
            remainingSeconds: stepDuration,
            progress: Math.round((nextSection / plan.sections.length) * 100),
          })
        } else {
          set({
            isRunning: false,
            currentSection: plan.sections.length - 1,
            currentStep: plan.sections[plan.sections.length - 1]?.timeline?.length ?? 0,
            remainingSeconds: 0,
            progress: 100,
          })
        }
      },

      setRemainingSeconds: (value) =>
        set((state) => ({
          remainingSeconds: clampTime(value, state.remainingSeconds),
        })),

      updateSettings: (settings) => set((state) => ({ settings: { ...state.settings, ...settings } })),

      addSession: (session) => set((state) => ({ history: [...state.history, session] })),

      unlockAchievement: (achievement) =>
        set((state) => {
          if (state.achievements.some((item) => item.id === achievement.id)) return state
          return { achievements: [...state.achievements, achievement] }
        }),
    }),
    {
      name: 'dance-trainer-store',
      version: 4,
      migrate: (persistedState: any, version) => {
        if (!persistedState) return persistedState
        if (version < 2) {
          const settings = persistedState.settings ?? {}
          if (typeof settings.musicVolume !== 'number') {
            settings.musicVolume = 0.7
          }
          persistedState.settings = settings
        }
        if (version < 3) {
          const settings = persistedState.settings ?? {}
          if (typeof settings.timerVisible !== 'boolean') settings.timerVisible = true
          if (!settings.timerPos) settings.timerPos = undefined
          persistedState.settings = settings
        }
        if (version < 4) {
          // refresh plans list to include newly added dances
          persistedState.plans = plans
          // ensure currentPlanId is valid
          const validIds = plans.map((p) => p.id)
          if (!validIds.includes(persistedState.currentPlanId)) {
            persistedState.currentPlanId = BASE_PLAN_ID
          }
          // sanitize builder selected plans
          if (persistedState.builder?.selectedPlans) {
            persistedState.builder.selectedPlans = (persistedState.builder.selectedPlans as any[]).filter((id) =>
              validIds.includes(id),
            )
          }
        }
        return persistedState
      },
      // do not persist the list of plans to allow code updates to add new ones
      partialize: (state) => {
        const { plans: _omitPlans, ...rest } = state as any
        return rest
      },
    },
  ),
)

export const selectCurrentPlan = (state: TrainingState) => findPlan(state.currentPlanId)
