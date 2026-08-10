import { useState, useEffect } from 'react'
import { Building2, BookOpen, Users, GraduationCap, Calendar } from 'lucide-react'
import axios from 'axios'

function Dashboard() {
  const [stats, setStats] = useState({
    auditoires: 0,
    cours: 0,
    promotions: 0,
    enseignants: 0,
    affectations: 0
  })
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    fetchStats()
  }, [])

  const fetchStats = async () => {
    try {
      const [audRes, courRes, promRes, ensRes, affRes] = await Promise.all([
        axios.get('/api/auditoires'),
        axios.get('/api/cours'),
        axios.get('/api/promotions'),
        axios.get('/api/enseignants'),
        axios.get('/api/affectations')
      ])
      
      setStats({
        auditoires: audRes.data.data.length,
        cours: courRes.data.data.length,
        promotions: promRes.data.data.length,
        enseignants: ensRes.data.data.length,
        affectations: affRes.data.data.length
      })
    } catch (error) {
      console.error('Error fetching stats:', error)
    } finally {
      setLoading(false)
    }
  }

  const statCards = [
    { title: 'Auditoires', value: stats.auditoires, icon: Building2, color: 'bg-blue-500' },
    { title: 'Cours', value: stats.cours, icon: BookOpen, color: 'bg-green-500' },
    { title: 'Promotions', value: stats.promotions, icon: GraduationCap, color: 'bg-purple-500' },
    { title: 'Enseignants', value: stats.enseignants, icon: Users, color: 'bg-orange-500' },
    { title: 'Affectations', value: stats.affectations, icon: Calendar, color: 'bg-red-500' },
  ]

  if (loading) {
    return (
      <div className="flex items-center justify-center h-64">
        <div className="text-gray-500">Chargement...</div>
      </div>
    )
  }

  return (
    <div className="page-panel space-y-8">
      <div className="flex flex-col gap-3 lg:gap-0 lg:flex-row lg:items-end lg:justify-between">
        <div>
          <h1 className="section-title">Tableau de bord</h1>
          <p className="mt-2 text-sm text-slate-600 max-w-2xl">
            Suivez l’activité de l’université avec des statistiques claires et des accès rapides aux modules de gestion.
          </p>
        </div>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        {statCards.map((stat) => {
          const Icon = stat.icon
          return (
            <div key={stat.title} className="card stat-card">
              <div className="flex items-center gap-4">
                <div className={`${stat.color} rounded-3xl p-4 shadow-lg shadow-slate-300/20`}>
                  <Icon className="h-6 w-6 text-white" />
                </div>
                <div>
                  <p className="text-sm font-semibold uppercase tracking-[0.16em] text-slate-500">{stat.title}</p>
                  <p className="mt-2 text-3xl font-bold text-slate-900">{stat.value}</p>
                </div>
              </div>
            </div>
          )
        })}
      </div>

      <div className="card">
        <div className="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
          <div>
            <h2 className="text-2xl font-semibold text-slate-900">Bienvenue dans le système de gestion des auditoires UKV</h2>
            <p className="mt-3 text-slate-600">
              Cette application permet à l'apparitorat central de gérer les auditoires, les affectations de cours et les promotions de l'université.
            </p>
          </div>
          <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <div className="rounded-3xl border border-slate-200 bg-slate-50 p-5">
              <h3 className="font-semibold text-slate-900 mb-2">Auditoires</h3>
              <p className="text-sm text-slate-600">Créez et suivez les salles avec leur capacité et équipement.</p>
            </div>
            <div className="rounded-3xl border border-slate-200 bg-slate-50 p-5">
              <h3 className="font-semibold text-slate-900 mb-2">Affectations</h3>
              <p className="text-sm text-slate-600">Planifiez les cours en tenant compte des disponibilités.</p>
            </div>
            <div className="rounded-3xl border border-slate-200 bg-slate-50 p-5">
              <h3 className="font-semibold text-slate-900 mb-2">Promotions</h3>
              <p className="text-sm text-slate-600">Organisez les promotions par année et spécialité.</p>
            </div>
            <div className="rounded-3xl border border-slate-200 bg-slate-50 p-5">
              <h3 className="font-semibold text-slate-900 mb-2">Enseignants</h3>
              <p className="text-sm text-slate-600">Gérez les professeurs et leurs départements.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  )
}

export default Dashboard
