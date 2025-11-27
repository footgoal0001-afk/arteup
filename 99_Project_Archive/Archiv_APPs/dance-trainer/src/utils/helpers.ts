export const mmss = (totalSeconds: number) => {
  const minutes = Math.floor(totalSeconds / 60)
    .toString()
    .padStart(2, '0')
  const seconds = Math.floor(totalSeconds % 60)
    .toString()
    .padStart(2, '0')
  return `${minutes}:${seconds}`
}

export const cn = (...classes: Array<string | false | undefined | null>) =>
  classes.filter(Boolean).join(' ')
