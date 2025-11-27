import { ReactNode } from 'react'
import { AnimatePresence, motion } from 'framer-motion'

type ModalProps = {
  open: boolean
  title?: string
  onClose: () => void
  children: ReactNode
  wide?: boolean
}

export const Modal = ({ open, title, onClose, children, wide }: ModalProps) => (
  <AnimatePresence>
    {open && (
      <motion.div
        className="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center px-4"
        initial={{ opacity: 0 }}
        animate={{ opacity: 1 }}
        exit={{ opacity: 0 }}
        onClick={onClose}
      >
        <motion.div
          className={`glass-card w-full ${wide ? 'max-w-4xl' : 'max-w-2xl'} p-6`}
          initial={{ scale: 0.9, opacity: 0 }}
          animate={{ scale: 1, opacity: 1 }}
          exit={{ scale: 0.9, opacity: 0 }}
          onClick={(event) => event.stopPropagation()}
        >
          {title && <h2 className="text-xl font-semibold mb-4">{title}</h2>}
          {children}
        </motion.div>
      </motion.div>
    )}
  </AnimatePresence>
)
