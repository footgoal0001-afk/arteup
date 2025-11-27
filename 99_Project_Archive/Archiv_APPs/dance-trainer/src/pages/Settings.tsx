import { Switch, Button } from '@components/ui'
import { useTrainingStore } from '@store/trainingStore'

export const Settings = () => {
  const { settings, updateSettings } = useTrainingStore()

  return (
    <div className="glass-card border-white/10 p-6 space-y-6">
      <h2 className="text-2xl font-semibold">Настройки</h2>

      <div className="space-y-4">
        <Switch
          label="Звук уведомлений"
          checked={settings.soundOn}
          onChange={(checked) => updateSettings({ soundOn: checked })}
        />
        <Switch
          label="Фоновая музыка"
          checked={settings.musicOn}
          onChange={(checked) => updateSettings({ musicOn: checked })}
        />
        <Switch
          label="Режим темной комнаты"
          checked={settings.darkRoom}
          onChange={(checked) => updateSettings({ darkRoom: checked })}
        />
        <Switch
          label="Метроном"
          checked={settings.metroOn}
          onChange={(checked) => updateSettings({ metroOn: checked })}
        />
      </div>

      <Button variant="ghost" onClick={() => localStorage.clear()}>
        Очистить сохранённые данные
      </Button>
    </div>
  )
}
