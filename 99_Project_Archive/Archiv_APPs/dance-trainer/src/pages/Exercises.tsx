import { BodyVisualization, VideoDemo, TechniqueChecklist } from '@components/exercises'
import { Button } from '@components/ui'

export const Exercises = () => (
  <div className="space-y-6">
    <section className="glass-card border-white/10 p-6">
      <div className="flex items-center justify-between">
        <div>
          <h2 className="text-2xl font-semibold text-white">Визуализация движения</h2>
          <p className="text-sm text-gray-400 mt-1">Следите за положением корпуса и конечностей</p>
        </div>
        <Button variant="secondary">Сохранить позу</Button>
      </div>
      <div className="mt-4">
        <BodyVisualization />
      </div>
    </section>

    <section className="grid md:grid-cols-2 gap-4">
      <VideoDemo src="/videos/cha-cha-basic.mp4" title="Cha-Cha Basic" loopPoints={{ start: 4, end: 20 }} />
      <VideoDemo src="/videos/rumba-walk.mp4" title="Rumba Walk" loopPoints={{ start: 0, end: 18 }} />
    </section>

    <section className="glass-card border-white/10 p-6">
      <h3 className="text-lg font-semibold text-white">Чек-лист техники</h3>
      <TechniqueChecklist
        items={[
          { label: 'Корпус над опорой' },
          { label: 'Пятка «поздно»' },
          { label: 'Контраст 2&3 4&1' },
        ]}
      />
    </section>
  </div>
)
