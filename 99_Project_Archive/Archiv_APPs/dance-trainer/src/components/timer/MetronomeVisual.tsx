import { motion } from 'framer-motion'
import { useTrainingStore } from '@store/trainingStore'

export const MetronomeVisual = () => {
  const { settings } = useTrainingStore()

  return (
    <div className="glass-card border-blue-500/30 p-6">
      <div className="flex items-center justify-between">
        <span className="text-xs uppercase tracking-[0.35em] text-blue-300">Метроном</span>
        <span className="text-lg font-semibold text-white">{settings.bpm} BPM</span>
      </div>
      <div className="mt-6 flex items-center justify-center">
        <motion.div
          className="w-24 h-24 rounded-full border border-blue-500/40 flex items-center justify-center"
          animate={{ scale: [1, 1.2, 1] }}
          transition={{ repeat: Infinity, duration: 60 / settings.bpm }}
        >
          <span className="w-10 h-10 bg-blue-500/80 rounded-full" />
        </motion.div>
      </div>
    </div>
  )
}
