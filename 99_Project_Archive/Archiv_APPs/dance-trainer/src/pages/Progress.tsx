import { ResponsiveContainer, LineChart, Line, XAxis, YAxis, CartesianGrid, Tooltip } from 'recharts'
import { Trophy, Calendar, Clock, Target } from 'lucide-react'
import { useTrainingStore } from '@store/trainingStore'

export const Progress = () => {
  const { history, achievements, progress } = useTrainingStore()

  const stats = {
    totalSessions: history.length,
    totalTime: history.reduce((acc, session) => acc + session.duration, 0),
    averageProgress:
      history.length > 0
        ? Math.round(
            history.reduce((acc, session) => acc + session.progress, 0) / history.length,
          )
        : 0,
    overallProgress: progress,
  }

  return (
    <div className="space-y-6">
      <section className="grid md:grid-cols-4 gap-4">
        <div className="glass-card border-white/10 p-6">
          <Calendar className="w-8 h-8 text-cyan-400 mb-2" />
          <div className="text-2xl font-bold">{stats.totalSessions}</div>
          <div className="text-sm text-gray-400">Тренировок</div>
        </div>
        <div className="glass-card border-white/10 p-6">
          <Clock className="w-8 h-8 text-blue-400 mb-2" />
          <div className="text-2xl font-bold">{Math.round(stats.totalTime / 60)}</div>
          <div className="text-sm text-gray-400">Минут занятий</div>
        </div>
        <div className="glass-card border-white/10 p-6">
          <Target className="w-8 h-8 text-emerald-400 mb-2" />
          <div className="text-2xl font-bold">{stats.averageProgress}%</div>
          <div className="text-sm text-gray-400">Средний прогресс</div>
        </div>
        <div className="glass-card border-white/10 p-6">
          <Trophy className="w-8 h-8 text-yellow-400 mb-2" />
          <div className="text-2xl font-bold">{achievements.length}</div>
          <div className="text-sm text-gray-400">Достижений</div>
        </div>
      </section>

      <section className="glass-card border-white/10 p-6">
        <h2 className="text-xl font-semibold mb-4">Прогресс по сессиям</h2>
        <div className="h-72">
          <ResponsiveContainer width="100%" height="100%">
            <LineChart data={history} margin={{ top: 10, right: 20, left: 0, bottom: 0 }}>
              <CartesianGrid strokeDasharray="3 3" stroke="#374151" />
              <XAxis dataKey="date" stroke="#9CA3AF" />
              <YAxis stroke="#9CA3AF" />
              <Tooltip
                contentStyle={{ backgroundColor: '#1F2937', borderRadius: '8px', border: '1px solid #374151' }}
                labelStyle={{ color: '#E5E7EB' }}
              />
              <Line type="monotone" dataKey="progress" stroke="#2DD4BF" strokeWidth={2} dot={{ r: 2 }} />
            </LineChart>
          </ResponsiveContainer>
        </div>
      </section>

      <section className="glass-card border-white/10 p-6">
        <h2 className="text-xl font-semibold mb-4">Достижения</h2>
        <div className="grid md:grid-cols-2 gap-4">
          {achievements.length === 0 && (
            <div className="text-center text-gray-400 py-12">
              <Trophy className="w-10 h-10 mx-auto mb-2 opacity-60" />
              Откройте первое достижение — завершите тренировку!
            </div>
          )}
          {achievements.map((achievement) => (
            <div key={achievement.id} className="glass-card border-white/5 p-4 flex items-center gap-4">
              <span className="text-2xl">{achievement.icon ?? '⭐'}</span>
              <div>
                <div className="font-semibold text-white">{achievement.name ?? achievement.id}</div>
                <div className="text-xs text-gray-400">
                  Получено {achievement.unlockedAt.toLocaleDateString('ru-RU')}
                </div>
              </div>
            </div>
          ))}
        </div>
      </section>
    </div>
  )
}
