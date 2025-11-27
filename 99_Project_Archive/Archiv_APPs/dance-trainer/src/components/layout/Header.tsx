import { useEffect, useState } from 'react'
import { NavLink } from 'react-router-dom'
import { Home, PlayCircle, BarChart3, Music2, Settings as SettingsIcon, X } from 'lucide-react'
import { Button } from '@components/ui'

const links = [
  { to: '/', label: 'Главная', icon: Home },
  { to: '/training', label: 'Тренировка', icon: PlayCircle },
  { to: '/progress', label: 'Прогресс', icon: BarChart3 },
  { to: '/exercises', label: 'Упражнения', icon: Music2 },
  { to: '/settings', label: 'Настройки', icon: SettingsIcon },
]

export const Header = () => {
  const [open, setOpen] = useState(false)

  useEffect(() => {
    const onKey = (e: KeyboardEvent) => {
      if (e.key === 'Escape') setOpen(false)
    }
    window.addEventListener('keydown', onKey)
    return () => window.removeEventListener('keydown', onKey)
  }, [])

  return (
    <header className="glass-card border-white/10 px-6 py-4 flex items-center justify-between">
      <div className="flex items-center gap-3">
        {/* Mobile hamburger (4 bars) */}
        <button
          className="md:hidden p-2 rounded-lg hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-cyan-500"
          aria-label="Открыть меню"
          onClick={() => setOpen(true)}
        >
          <span className="block w-5 h-[2px] bg-white mb-1" />
          <span className="block w-5 h-[2px] bg-white mb-1" />
          <span className="block w-5 h-[2px] bg-white mb-1" />
          <span className="block w-5 h-[2px] bg-white" />
        </button>

        <div>
          <span className="text-xs uppercase tracking-[0.4em] text-cyan-400">Nano OffBeat</span>
          <h1 className="text-xl font-semibold text-white">Dance Trainer</h1>
        </div>
      </div>

      {/* Desktop nav */}
      <nav className="hidden md:flex gap-2">
        {links.map(({ to, label, icon: Icon }) => (
          <NavLink
            key={to}
            to={to}
            className={({ isActive }) =>
              `flex items-center gap-2 px-3 py-2 rounded-xl transition ${
                isActive ? 'bg-white/20 text-white' : 'text-gray-300 hover:text-white'
              }`
            }
          >
            <Icon className="w-4 h-4" />
            <span className="text-sm">{label}</span>
          </NavLink>
        ))}
      </nav>

      <Button size="sm" variant="secondary" className="hidden md:inline-flex">PWA Установить</Button>

      {/* Mobile drawer */}
      {open && (
        <>
          <div className="fixed inset-0 bg-black/40 z-[100]" onClick={() => setOpen(false)} />
          <div className="fixed top-0 left-0 bottom-0 w-72 z-[110] glass-card border-white/10 p-6">
            <div className="flex items-center justify-between mb-4">
              <span className="text-sm uppercase tracking-[0.3em] text-gray-300">Меню</span>
              <button
                aria-label="Закрыть меню"
                className="p-2 rounded-lg hover:bg-white/10"
                onClick={() => setOpen(false)}
              >
                <X className="w-5 h-5" />
              </button>
            </div>
            <nav className="flex flex-col gap-2">
              {links.map(({ to, label, icon: Icon }) => (
                <NavLink
                  key={to}
                  to={to}
                  onClick={() => setOpen(false)}
                  className={({ isActive }) =>
                    `flex items-center gap-2 px-3 py-2 rounded-xl transition ${
                      isActive ? 'bg-white/20 text-white' : 'text-gray-300 hover:text-white'
                    }`
                  }
                >
                  <Icon className="w-4 h-4" />
                  <span className="text-sm">{label}</span>
                </NavLink>
              ))}
            </nav>
          </div>
        </>
      )}
    </header>
  )
}
