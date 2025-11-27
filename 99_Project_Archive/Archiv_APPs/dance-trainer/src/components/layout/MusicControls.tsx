import { useEffect } from 'react'
import { Switch } from '@components/ui'
import { useAudio } from '@hooks/useAudio'
import { useTrainingStore } from '@store/trainingStore'
import trackSrc from '@assets/audio/cha-cha-80-bpm.webm?url'

const BASE_TRACK_BPM = 80

export const MusicControls = () => {
  const { settings, updateSettings } = useTrainingStore()
  const { initAudio, audioEngine } = useAudio()

  const toggleMusic = async (next: boolean) => {
    if (next) {
      await initAudio()
      await audioEngine.resumeContext()
      await audioEngine.loadMusic(trackSrc)
      await audioEngine.setMusicVolume(settings.musicVolume)
    }

    updateSettings({ musicOn: next })
    if (next) {
      audioEngine.setMusicPlaybackRate(settings.bpm / BASE_TRACK_BPM)
      audioEngine.playMusic()
    } else {
      audioEngine.stopMusic()
    }
  }

  useEffect(() => {
    if (!settings.musicOn) return
    audioEngine.setMusicPlaybackRate(settings.bpm / BASE_TRACK_BPM)
    void audioEngine.setBpm(settings.bpm)
  }, [settings.musicOn, settings.bpm, audioEngine])

  useEffect(() => {
    if (!settings.musicOn) return
    void audioEngine.setMusicVolume(settings.musicVolume)
  }, [settings.musicOn, settings.musicVolume, audioEngine])

  return (
    <div className="glass-card border-white/10 p-4 flex items-center justify-between gap-4">
      <div className="flex-1">
        <h3 className="text-sm font-semibold text-white">Фоновая музыка</h3>
        <p className="text-xs text-gray-400">Темп и громкость фонового трека</p>
        <div className="mt-3 flex items-center gap-3">
          <label className="text-xs text-gray-400 w-16">Темп</label>
          <input
            type="range"
            min={60}
            max={140}
            step={1}
            value={settings.bpm}
            onChange={(e) => {
              const bpm = Number(e.target.value)
              updateSettings({ bpm })
              audioEngine.setMusicPlaybackRate(bpm / BASE_TRACK_BPM)
              void audioEngine.setBpm(bpm)
            }}
            className="w-40"
            aria-label="Music tempo"
          />
          <span className="text-xs text-gray-400 w-10 tabular-nums text-right">{settings.bpm}</span>
        </div>

        <div className="mt-3 flex items-center gap-3">
          <label className="text-xs text-gray-400 w-16">Громк.</label>
          <input
            type="range"
            min={0}
            max={1}
            step={0.01}
            value={settings.musicVolume}
            onChange={(e) => {
              const v = Number(e.target.value)
              updateSettings({ musicVolume: v })
              void audioEngine.setMusicVolume(v)
            }}
            className="w-40"
            aria-label="Music volume"
            disabled={!settings.musicOn}
          />
          <span className="text-xs text-gray-400 w-8 tabular-nums text-right">
            {Math.round(settings.musicVolume * 100)}%
          </span>
        </div>
      </div>
      <Switch checked={settings.musicOn} onChange={(checked) => void toggleMusic(checked)} />
    </div>
  )
}
