import { BrowserRouter as Router, Routes, Route } from 'react-router-dom'
import Layout from './components/Layout'
import Dashboard from './pages/Dashboard'
import Auditoires from './pages/Auditoires'
import Cours from './pages/Cours'
import Promotions from './pages/Promotions'
import Enseignants from './pages/Enseignants'
import Affectations from './pages/Affectations'

function App() {
  return (
    <Router>
      <Layout>
        <Routes>
          <Route path="/" element={<Dashboard />} />
          <Route path="/auditoires" element={<Auditoires />} />
          <Route path="/cours" element={<Cours />} />
          <Route path="/promotions" element={<Promotions />} />
          <Route path="/enseignants" element={<Enseignants />} />
          <Route path="/affectations" element={<Affectations />} />
        </Routes>
      </Layout>
    </Router>
  )
}

export default App
