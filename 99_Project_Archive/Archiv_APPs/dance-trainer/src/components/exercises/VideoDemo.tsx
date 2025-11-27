import { useRef, useState } from 'react'
import { Play, Pause, RotateCcw } from 'lucide-react'
import { Button } from '@components/ui'

type VideoDemoProps = {
  src: string
  title: string
  loopPoints?: { start: number; end: number }
}

export const VideoDemo = ({ src, title, loopPoints }: VideoDemoProps) => {
  const videoRef = useRef<HTMLVideoElement>(null)
  const [isPlaying, setIsPlaying] = useState(false)

  const togglePlay = () => {
    const video = videoRef.current
    if (!video) return

    if (isPlaying) {
      video.pause()
      setIsPlaying(false)
    } else {
      void video.play()
      setIsPlaying(true)
    }
  }

  const handleReset = () => {
    const video = videoRef.current
    if (!video) return
    video.currentTime = loopPoints?.start ?? 0
    if (!isPlaying) {
      void video.play()
      setIsPlaying(true)
    }
  }

  return (
    <div className="glass-card border-white/10 p-4">
      <h4 className="text-sm font-semibold text-white mb-2">{title}</h4>
      <video
        ref={videoRef}
        src={src}
        loop
        className="w-full rounded-xl border border-white/10"
        controls={false}
        onTimeUpdate={() => {
          const video = videoRef.current
          if (video && loopPoints && video.currentTime > loopPoints.end) {
            video.currentTime = loopPoints.start
          }
        }}
      />
      <div className="flex gap-2 mt-3">
        <Button size="sm" onClick={togglePlay}>
          {isPlaying ? <Pause className="w-4 h-4" /> : <Play className="w-4 h-4" />}
        </Button>
        <Button size="sm" variant="secondary" onClick={handleReset}>
          <RotateCcw className="w-4 h-4" />
        </Button>
      </div>
    </div>
  )
}
