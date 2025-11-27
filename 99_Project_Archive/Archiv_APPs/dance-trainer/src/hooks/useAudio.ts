import { useEffect, useState, useCallback } from 'react'
import { audioEngine } from '@services/audioEngine'

type ToneModule = typeof import('tone')

let toneModule: ToneModule | null = null

async function getTone() {
  if (!toneModule) {
    toneModule = await import('tone')
  }
  return toneModule
}

export const useAudio = () => {
  const [ready, setReady] = useState(false)

  const initAudio = useCallback(async () => {
    const Tone = await getTone()
    await Tone.start()
    if (Tone.getContext().state !== 'running') {
      await Tone.getContext().resume()
    }
    if (!ready) {
      await audioEngine.initialize()
      setReady(true)
    }
  }, [ready])

  useEffect(() => {
    return () => {
      audioEngine.stopMetronome()
      audioEngine.stopMusic()
    }
  }, [])

  const tick = useCallback(
    async (options?: { frequency?: number; duration?: number; volume?: number }) => {
      await audioEngine.playTick(options)
    },
    [],
  )

  return {
    ready,
    initAudio,
    audioEngine,
    tick,
  }
}
