export type SectionTimelineStep = {
  label: string
  detail?: string
  seconds: number
}

export type Section = {
  title: string
  minutes: number
  cues: string[]
  details?: string[]
  metronome?: boolean
  timeline?: SectionTimelineStep[]
}

export type DancePlan = {
  id: 'cha' | 'rumba' | 'samba' | 'jive' | 'paso'
  name: string
  totalMin: number
  sections: Section[]
}

export type TrainingSettings = {
  soundOn: boolean
  musicOn: boolean
  darkRoom: boolean
  metroOn: boolean
  bpm: number
  musicVolume: number
  timerVisible: boolean
  timerPos?: { left: number; top: number }
}

export type Achievement = {
  id: string
  name?: string
  icon?: string
  unlockedAt: Date
}

export type TrainingSession = {
  date: string
  duration: number
  progress: number
}
