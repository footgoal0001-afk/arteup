import { ReactNode } from 'react'
import { Header } from './Header'
import { Sidebar } from './Sidebar'

type LayoutProps = {
  children: ReactNode
}

export const Layout = ({ children }: LayoutProps) => (
  <div className="min-h-screen">
    <Header />
    <main className="max-w-7xl mx-auto w-full px-6 py-6 grid lg:grid-cols-[280px_1fr] gap-6">
      <Sidebar />
      <div className="space-y-6">{children}</div>
    </main>
  </div>
)
