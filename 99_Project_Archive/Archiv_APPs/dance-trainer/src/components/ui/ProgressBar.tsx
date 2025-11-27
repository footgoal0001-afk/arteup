type ProgressBarProps = {
  value: number
}

export const ProgressBar = ({ value }: ProgressBarProps) => (
  <div className="w-full bg-gray-700 rounded-full h-2">
    <div
      className="h-2 rounded-full transition-all duration-300 bg-gradient-to-r from-cyan-500 via-blue-500 to-purple-500"
      style={{ width: `${Math.min(100, Math.max(0, value))}%` }}
    />
  </div>
)
