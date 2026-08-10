import { useState } from 'react'
import { Link, useLocation } from 'react-router-dom'
import { Building2, BookOpen, Users, GraduationCap, Calendar, LayoutDashboard, Menu, X } from 'lucide-react'

function Layout({ children }) {
  const [menuOpen, setMenuOpen] = useState(false)
  const location = useLocation()
  
  const navItems = [
    { path: '/', label: 'Tableau de bord', icon: LayoutDashboard },
    { path: '/auditoires', label: 'Auditoires', icon: Building2 },
    { path: '/cours', label: 'Cours', icon: BookOpen },
    { path: '/promotions', label: 'Promotions', icon: GraduationCap },
    { path: '/enseignants', label: 'Enseignants', icon: Users },
    { path: '/affectations', label: 'Affectations', icon: Calendar },
  ]

  return (
    <div className="min-h-screen bg-slate-100">
      <nav className="bg-slate-950 text-slate-100 shadow-xl shadow-slate-900/10">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="flex items-center justify-between gap-4 py-4">
            <div className="flex items-center gap-3">
              <div className="flex h-14 w-14 items-center justify-center rounded-3xl border border-slate-700 bg-slate-900 p-2 shadow-lg shadow-slate-900/20">
                <img src="/ukv-logo.svg" alt="Logo UKV" className="h-full w-full object-contain" />
              </div>
              <div>
                <p className="text-xs uppercase tracking-[0.3em] text-primary-300">UKV</p>
                <h1 className="text-xl font-semibold tracking-tight">Gestion des Auditoires</h1>
              </div>
            </div>

            <div className="hidden md:flex items-center gap-2">
              {navItems.map((item) => {
                const Icon = item.icon
                const isActive = location.pathname === item.path
                return (
                  <Link
                    key={item.path}
                    to={item.path}
                    className={`nav-link ${isActive ? 'nav-link-active' : 'nav-link-inactive'}`}
                  >
                    <Icon className="h-4 w-4" />
                    {item.label}
                  </Link>
                )
              })}
            </div>

            <button
              type="button"
              className="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-700 bg-slate-900 text-slate-200 hover:bg-slate-800 md:hidden"
              onClick={() => setMenuOpen(!menuOpen)}
            >
              {menuOpen ? <X className="h-5 w-5" /> : <Menu className="h-5 w-5" />}
            </button>
          </div>

          {menuOpen && (
            <div className="space-y-2 pb-4 md:hidden">
              {navItems.map((item) => {
                const Icon = item.icon
                const isActive = location.pathname === item.path
                return (
                  <Link
                    key={item.path}
                    to={item.path}
                    onClick={() => setMenuOpen(false)}
                    className={`nav-link ${isActive ? 'nav-link-active' : 'nav-link-inactive'} rounded-3xl px-4 py-3`}
                  >
                    <Icon className="h-4 w-4" />
                    {item.label}
                  </Link>
                )
              })}
            </div>
          )}
        </div>
      </nav>
      <main className="page-inner py-10">
        {children}
      </main>
    </div>
  )
}

export default Layout
