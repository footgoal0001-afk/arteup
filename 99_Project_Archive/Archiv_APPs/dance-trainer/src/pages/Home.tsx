import { Button } from '@components/ui'
import { FloatingTimer } from '@components/timer'
import { useNavigate } from 'react-router-dom'

export const Home = () => {
  const navigate = useNavigate()

  return (
    <div className="space-y-8">
      <FloatingTimer />
      <section className="glass-card border-white/10 p-8">
        <h2 className="text-3xl font-semibold">Добро пожаловать в Nano OffBeat</h2>
        <p className="mt-3 text-gray-300 max-w-3xl">
          Составляйте персональные тренировки Cha-Cha & Rumba, отслеживайте прогресс, получайте достижения и изучайте технику с 3D визуализацией.
        </p>
        <div className="mt-6 flex flex-wrap gap-3">
          <Button size="lg" onClick={() => navigate('/training')}>
            Начать тренировку
          </Button>
          <Button variant="secondary" size="lg" onClick={() => navigate('/progress')}>
            Смотреть прогресс
          </Button>
        </div>
      </section>

      <section className="grid md:grid-cols-3 gap-4">
        {[
          {
            title: 'Интерактивный таймер',
            description: 'Таймлайны, метроном, визуализация темпа и контроль времени на каждом шаге.',
          },
          {
            title: '3D-визуализация',
            description: 'Следите за траекторией движения корпуса и конечностей при разборе техники.',
          },
          {
            title: 'Система достижений',
            description: 'Открывайте награды за регулярные тренировки и новые комбинации.',
          },
        ].map((card) => (
          <div key={card.title} className="glass-card border-white/5 p-6">
            <h3 className="text-lg font-semibold text-white">{card.title}</h3>
            <p className="text-sm text-gray-400 mt-2">{card.description}</p>
          </div>
        ))}
      </section>
    </div>
  )
}
