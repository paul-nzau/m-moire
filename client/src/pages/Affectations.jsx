import { useState, useEffect } from 'react'
import { Plus, Edit, Trash2, Calendar, Clock, MapPin } from 'lucide-react'
import axios from 'axios'

function Affectations() {
  const [affectations, setAffectations] = useState([])
  const [cours, setCours] = useState([])
  const [auditoires, setAuditoires] = useState([])
  const [showModal, setShowModal] = useState(false)
  const [editingItem, setEditingItem] = useState(null)
  const [formData, setFormData] = useState({
    cours_id: '',
    auditoire_id: '',
    jour: '',
    heure_debut: '',
    heure_fin: '',
    semestre: ''
  })

  const jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi']

  useEffect(() => {
    fetchData()
  }, [])

  const fetchData = async () => {
    try {
      const [affRes, courRes, audRes] = await Promise.all([
        axios.get('/api/affectations'),
        axios.get('/api/cours'),
        axios.get('/api/auditoires')
      ])
      setAffectations(affRes.data.data)
      setCours(courRes.data.data)
      setAuditoires(audRes.data.data)
    } catch (error) {
      console.error('Error fetching data:', error)
    }
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    try {
      if (editingItem) {
        await axios.put(`/api/affectations/${editingItem.id}`, formData)
      } else {
        await axios.post('/api/affectations', formData)
      }
      fetchData()
      setShowModal(false)
      setEditingItem(null)
      setFormData({ cours_id: '', auditoire_id: '', jour: '', heure_debut: '', heure_fin: '', semestre: '' })
    } catch (error) {
      console.error('Error saving affectation:', error)
      alert(error.response?.data?.error || 'Erreur lors de la création de l\'affectation')
    }
  }

  const handleEdit = (item) => {
    setEditingItem(item)
    setFormData({
      cours_id: item.cours_id,
      auditoire_id: item.auditoire_id,
      jour: item.jour,
      heure_debut: item.heure_debut,
      heure_fin: item.heure_fin,
      semestre: item.semestre || ''
    })
    setShowModal(true)
  }

  const handleDelete = async (id) => {
    if (window.confirm('Êtes-vous sûr de vouloir supprimer cette affectation ?')) {
      try {
        await axios.delete(`/api/affectations/${id}`)
        fetchData()
      } catch (error) {
        console.error('Error deleting affectation:', error)
      }
    }
  }

  const handleModalClose = () => {
    setShowModal(false)
    setEditingItem(null)
    setFormData({ cours_id: '', auditoire_id: '', jour: '', heure_debut: '', heure_fin: '', semestre: '' })
  }

  const getJourIndex = (jour) => jours.indexOf(jour)

  const sortedAffectations = [...affectations].sort((a, b) => {
    const jourA = getJourIndex(a.jour)
    const jourB = getJourIndex(b.jour)
    if (jourA !== jourB) return jourA - jourB
    return a.heure_debut.localeCompare(b.heure_debut)
  })

  return (
    <div className="page-panel space-y-6">
      <div className="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
          <h1 className="section-title">Gestion des Affectations</h1>
          <p className="mt-2 text-sm text-slate-600 max-w-2xl">
            Planifiez les cours et vérifiez les conflits d’horaires directement depuis un tableau clair et moderne.
          </p>
        </div>
        <button
          onClick={() => setShowModal(true)}
          className="btn-primary inline-flex items-center"
        >
          <Plus className="h-5 w-5 mr-2" />
          Nouvelle Affectation
        </button>
      </div>

      <div className="card">
        <div className="table-container">
          <table className="data-table">
            <thead>
              <tr>
                <th>Cours</th>
                <th>Auditoire</th>
                <th>Jour</th>
                <th>Horaires</th>
                <th>Semestre</th>
                <th>Enseignant</th>
                <th>Promotion</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              {sortedAffectations.map((affectation) => (
                <tr key={affectation.id}>
                  <td className="font-medium">
                    {affectation.cours_code} - {affectation.cours_titre}
                  </td>
                  <td>
                    <div className="flex items-center">
                      <MapPin className="h-4 w-4 mr-1 text-gray-500" />
                      {affectation.auditoire_nom} ({affectation.auditoire_capacite} places)
                    </div>
                  </td>
                  <td>{affectation.jour}</td>
                  <td>
                    <div className="flex items-center">
                      <Clock className="h-4 w-4 mr-1 text-gray-500" />
                      {affectation.heure_debut} - {affectation.heure_fin}
                    </div>
                  </td>
                  <td>{affectation.semestre || '-'}</td>
                  <td>
                    {affectation.enseignant_nom 
                      ? `${affectation.enseignant_prenom} ${affectation.enseignant_nom}` 
                      : '-'}
                  </td>
                  <td>{affectation.promotion_nom || '-'}</td>
                  <td>
                    <div className="flex space-x-2">
                      <button
                        onClick={() => handleEdit(affectation)}
                        className="text-blue-600 hover:text-blue-800"
                      >
                        <Edit className="h-5 w-5" />
                      </button>
                      <button
                        onClick={() => handleDelete(affectation.id)}
                        className="text-red-600 hover:text-red-800"
                      >
                        <Trash2 className="h-5 w-5" />
                      </button>
                    </div>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
          {affectations.length === 0 && (
            <div className="text-center py-8 text-gray-500">
              Aucune affectation enregistrée
            </div>
          )}
        </div>
      </div>

      {showModal && (
        <div className="modal-backdrop">
          <div className="modal-panel">
            <div className="flex items-center justify-between gap-4 border-b border-slate-200 pb-4 mb-5">
              <div>
                <h2 className="text-xl font-semibold text-slate-900">
                  {editingItem ? 'Modifier' : 'Nouvelle'} Affectation
                </h2>
                <p className="mt-1 text-sm text-slate-500">Planifiez un cours dans un auditoire disponible.</p>
              </div>
              <button type="button" onClick={handleModalClose} className="text-slate-400 hover:text-slate-700">
                ✕
              </button>
            </div>
            <form onSubmit={handleSubmit}>
              <div className="space-y-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Cours *
                  </label>
                  <select
                    required
                    value={formData.cours_id}
                    onChange={(e) => setFormData({ ...formData, cours_id: e.target.value })}
                    className="input-field"
                  >
                    <option value="">Sélectionner...</option>
                    {cours.map((cour) => (
                      <option key={cour.id} value={cour.id}>
                        {cour.code} - {cour.titre}
                      </option>
                    ))}
                  </select>
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Auditoire *
                  </label>
                  <select
                    required
                    value={formData.auditoire_id}
                    onChange={(e) => setFormData({ ...formData, auditoire_id: e.target.value })}
                    className="input-field"
                  >
                    <option value="">Sélectionner...</option>
                    {auditoires.map((aud) => (
                      <option key={aud.id} value={aud.id}>
                        {aud.nom} ({aud.capacite} places)
                      </option>
                    ))}
                  </select>
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Jour *
                  </label>
                  <select
                    required
                    value={formData.jour}
                    onChange={(e) => setFormData({ ...formData, jour: e.target.value })}
                    className="input-field"
                  >
                    <option value="">Sélectionner...</option>
                    {jours.map((jour) => (
                      <option key={jour} value={jour}>
                        {jour}
                      </option>
                    ))}
                  </select>
                </div>
                <div className="grid grid-cols-2 gap-4">
                  <div>
                    <label className="block text-sm font-medium text-gray-700 mb-1">
                      Heure début *
                    </label>
                    <input
                      type="time"
                      required
                      value={formData.heure_debut}
                      onChange={(e) => setFormData({ ...formData, heure_debut: e.target.value })}
                      className="input-field"
                    />
                  </div>
                  <div>
                    <label className="block text-sm font-medium text-gray-700 mb-1">
                      Heure fin *
                    </label>
                    <input
                      type="time"
                      required
                      value={formData.heure_fin}
                      onChange={(e) => setFormData({ ...formData, heure_fin: e.target.value })}
                      className="input-field"
                    />
                  </div>
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Semestre
                  </label>
                  <select
                    value={formData.semestre}
                    onChange={(e) => setFormData({ ...formData, semestre: e.target.value })}
                    className="input-field"
                  >
                    <option value="">Sélectionner...</option>
                    <option value="Semestre 1">Semestre 1</option>
                    <option value="Semestre 2">Semestre 2</option>
                  </select>
                </div>
              </div>
              <div className="flex justify-end space-x-3 mt-6">
                <button
                  type="button"
                  onClick={handleModalClose}
                  className="btn-secondary"
                >
                  Annuler
                </button>
                <button type="submit" className="btn-primary">
                  {editingItem ? 'Modifier' : 'Créer'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  )
}

export default Affectations
