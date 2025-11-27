type ChecklistItem = {
  label: string
  done?: boolean
}

type TechniqueChecklistProps = {
  items: ChecklistItem[]
  onToggle?: (index: number) => void
}

export const TechniqueChecklist = ({ items, onToggle }: TechniqueChecklistProps) => (
  <div className="space-y-2">
    {items.map((item, index) => (
      <label key={index} className="flex items-center gap-3 text-sm text-gray-200 cursor-pointer">
        <input
          type="checkbox"
          className="rounded border-gray-600 bg-transparent focus:ring-cyan-500"
          checked={item.done}
          onChange={() => onToggle?.(index)}
        />
        <span>{item.label}</span>
      </label>
    ))}
  </div>
)
