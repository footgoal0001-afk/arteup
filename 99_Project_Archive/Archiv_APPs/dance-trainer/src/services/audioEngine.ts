type ToneModule = typeof import('tone')

export class AudioEngine {
  private tone: ToneModule | null = null
  private metronome: import('tone').Sequence<string> | null = null
  private musicPlayer: import('tone').Player | null = null
  private musicVolumeNode: import('tone').Volume | null = null
  private synth: import('tone').PolySynth | null = null
  private initialized = false
  private currentTrack: string | null = null
  private musicLoaded = false
  private hasUserGesture = false
  private musicVolume = 0.7
  private isMusicPlaying = false

  private async ensureTone(): Promise<ToneModule> {
    if (!this.tone) {
      this.tone = await import('tone')
    }
    return this.tone
  }

  async initialize() {
    if (this.initialized) return
    const Tone = await this.ensureTone()
    this.synth = new Tone.PolySynth().toDestination()
    Tone.Transport.bpm.value = 100
    this.setupMetronome(Tone)
    this.initialized = true
  }

  async resumeContext() {
    const Tone = await this.ensureTone()
    await Tone.start()
    if (Tone.getContext().state !== 'running') {
      await Tone.getContext().resume()
    }
    this.hasUserGesture = true
  }

  private setupMetronome(Tone: ToneModule) {
    if (this.metronome || !this.synth) return
    this.metronome = new Tone.Sequence<string>(
      (time, note) => {
        this.synth?.triggerAttackRelease(note, '8n', time)
      },
      ['C4', 'C4', 'C4', 'C5'],
      '4n',
    )
  }

  async setBpm(bpm: number) {
    const Tone = await this.ensureTone()
    Tone.Transport.bpm.value = bpm
  }

  async startMetronome() {
    const Tone = await this.ensureTone()
    if (this.metronome && this.hasUserGesture) {
      this.metronome.start(0)
      Tone.Transport.start()
    }
  }

  async stopMetronome() {
    const Tone = await this.ensureTone()
    if (this.metronome) {
      this.metronome.stop()
    }
    Tone.Transport.stop()
  }

  async loadMusic(url: string) {
    const Tone = await this.ensureTone()
    if (this.currentTrack === url && this.musicPlayer && this.musicLoaded) return
    this.musicPlayer?.dispose()
    this.musicLoaded = false
    this.isMusicPlaying = false

    // ensure volume node for music playback exists
    if (!this.musicVolumeNode) {
      this.musicVolumeNode = new Tone.Volume(Tone.gainToDb(this.musicVolume)).toDestination()
    }

    // route player through volume node instead of straight to destination
    const player = new Tone.Player({ loop: true, autostart: false })
    try {
      await player.load(url)
      this.musicLoaded = true
    } catch (error) {
      player.dispose()
      this.musicLoaded = false
      throw error
    }

    player.connect(this.musicVolumeNode!)
    this.musicPlayer = player
    this.currentTrack = url
  }

  playMusic() {
    if (this.musicPlayer && this.musicLoaded && this.hasUserGesture) {
      if (this.isMusicPlaying) return
      // избегаем наложений: сначала останавливаем текущий плейбек
      try {
        this.musicPlayer.stop()
      } catch {}
      this.musicPlayer.start()
      this.isMusicPlaying = true
    }
  }

  stopMusic() {
    try {
      this.musicPlayer?.stop()
    } finally {
      this.isMusicPlaying = false
    }
  }

  setMusicPlaybackRate(rate: number) {
    if (this.musicPlayer) {
      const safeRate = Number.isFinite(rate) ? Math.max(0.5, Math.min(2.5, rate)) : 1
      this.musicPlayer.playbackRate = safeRate
    }
  }

  async setMusicVolume(volume: number) {
    const Tone = await this.ensureTone()
    const v = Number.isFinite(volume) ? Math.max(0, Math.min(1, volume)) : this.musicVolume
    this.musicVolume = v
    if (!this.musicVolumeNode) {
      this.musicVolumeNode = new Tone.Volume(Tone.gainToDb(v)).toDestination()
      if (this.musicPlayer) {
        this.musicPlayer.disconnect()
        this.musicPlayer.connect(this.musicVolumeNode)
      }
    } else {
      this.musicVolumeNode.volume.value = Tone.gainToDb(v)
    }
  }

  async playTick({ frequency = 1040, duration = 0.15, volume = 0.5 } = {}) {
    const Tone = await this.ensureTone()
    await this.resumeContext()
    if (!this.synth) {
      this.synth = new Tone.PolySynth().toDestination()
    }
    this.synth.volume.value = Tone.gainToDb(volume)
    this.synth.triggerAttackRelease(frequency, duration)
  }
}

export const audioEngine = new AudioEngine()
