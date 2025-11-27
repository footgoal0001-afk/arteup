type SwitchProps = {
  checked: boolean
  onChange: (checked: boolean) => void
  label?: string
}

export const Switch = ({ checked, onChange, label }: SwitchProps) => (
  <label className="flex items-center gap-3 cursor-pointer select-none">
    {label && <span className="text-sm text-gray-300">{label}</span>}
    <span
      className={`w-10 h-5 flex items-center rounded-full p-1 transition ${
        checked ? 'bg-cyan-500' : 'bg-gray-600'
      }`}
      onClick={() => onChange(!checked)}
    >
      <span
        className={`bg-white w-4 h-4 rounded-full shadow transform transition ${
          checked ? 'translate-x-5' : ''
        }`}
      />
    </span>
  </label>
)
