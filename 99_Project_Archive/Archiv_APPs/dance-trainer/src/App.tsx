import { Routes, Route } from 'react-router-dom'
import { Layout } from '@components/layout/Layout'
import { Home } from '@pages/Home'
import { Training } from '@pages/Training'
import { Progress } from '@pages/Progress'
import { Exercises } from '@pages/Exercises'
import { Settings } from '@pages/Settings'

function App() {
  return (
    <Layout>
      <Routes>
        <Route path="/" element={<Home />} />
        <Route path="/training" element={<Training />} />
        <Route path="/progress" element={<Progress />} />
        <Route path="/exercises" element={<Exercises />} />
        <Route path="/settings" element={<Settings />} />
      </Routes>
    </Layout>
  )
}

export default App
