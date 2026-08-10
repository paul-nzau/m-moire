import { useState, useEffect } from 'react'
import { Plus, Edit, Trash2, Building2 } from 'lucide-react'
import axios from 'axios'

function Auditoires() {
  const [auditoires, setAuditoires] = useState([])
  const [showModal, setShowModal] = useState(false)
  const [editingItem, setEditingItem] = useState(null)
  const [formData, setFormData] = useState({
    nom: '',
    capacite: '',
    batiment: '',
    etage: '',
    equipements: ''
  })

  useEffect(() => {
    fetchAuditoires()
  }, [])

  const fetchAuditoires = async () => {
    try {
      const response = await axios.get('/api/auditoires')
      setAuditoires(response.data.data)
    } catch (error) {
      console.error('Error fetching auditoires:', error)
    }
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    try {
      if (editingItem) {
        await axios.put(`/api/auditoires/${editingItem.id}`, formData)
      } else {
        await axios.post('/api/auditoires', formData)
      }
      fetchAuditoires()
      setShowModal(false)
      setEditingItem(null)
      setFormData({ nom: '', capacite: '', batiment: '', etage: '', equipements: '' })
    } catch (error) {
      console.error('Error saving auditoire:', error)
    }
  }

  const handleEdit = (item) => {
    setEditingItem(item)
    setFormData({
      nom: item.nom,
      capacite: item.capacite,
      batiment: item.batiment || '',
      etage: item.etage || '',
      equipements: item.equipements || ''
    })
    setShowModal(true)
  }

  const handleDelete = async (id) => {
    if (window.confirm('Êtes-vous sûr de vouloir supprimer cet auditoire ?')) {
      try {
        await axios.delete(`/api/auditoires/${id}`)
        fetchAuditoires()
      } catch (error) {
        console.error('Error deleting auditoire:', error)
      }
    }
  }

  const handleModalClose = () => {
    setShowModal(false)
    setEditingItem(null)
    setFormData({ nom: '', capacite: '', batiment: '', etage: '', equipements: '' })
  }

  return (
    <div className="page-panel space-y-6">
      <div className="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
          <h1 className="section-title">Gestion des Auditoires</h1>
          <p className="mt-2 text-sm text-slate-600 max-w-2xl">
            Créez, modifiez et consultez facilement les auditoires avec leurs spécifications et disponibilités.
          </p>
        </div>
        <button
          onClick={() => setShowModal(true)}
          className="btn-primary inline-flex items-center"
        >
          <Plus className="h-5 w-5 mr-2" />
          Nouvel Auditoire
        </button>
      </div>

      <div className="card">
        <div className="table-container">
          <table className="data-table">
            <thead>
              <tr>
                <th>Nom</th>
                <th>Capacité</th>
                <th>Bâtiment</th>
                <th>Étage</th>
                <th>Équipements</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              {auditoires.map((auditoire) => (
                <tr key={auditoire.id}>
                  <td className="font-medium">{auditoire.nom}</td>
                  <td>{auditoire.capacite} places</td>
                  <td>{auditoire.batiment || '-'}</td>
                  <td>{auditoire.etage || '-'}</td>
                  <td>{auditoire.equipements || '-'}</td>
                  <td>
                    <div className="flex space-x-2">
                      <button
                        onClick={() => handleEdit(auditoire)}
                        className="text-blue-600 hover:text-blue-800"
                      >
                        <Edit className="h-5 w-5" />
                      </button>
                      <button
                        onClick={() => handleDelete(auditoire.id)}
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
          {auditoires.length === 0 && (
            <div className="text-center py-8 text-gray-500">
              Aucun auditoire enregistré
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
                  {editingItem ? 'Modifier' : 'Nouvel'} Auditoire
                </h2>
                <p className="mt-1 text-sm text-slate-500">Entrez les détails de l'auditoire.</p>
              </div>
              <button type="button" onClick={handleModalClose} className="text-slate-400 hover:text-slate-700">
                ✕
              </button>
            </div>
            <form onSubmit={handleSubmit}>
              <div className="space-y-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Nom *
                  </label>
                  <input
                    type="text"
                    required
                    value={formData.nom}
                    onChange={(e) => setFormData({ ...formData, nom: e.target.value })}
                    className="input-field"
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Capacité *
                  </label>
                  <input
                    type="number"
                    required
                    value={formData.capacite}
                    onChange={(e) => setFormData({ ...formData, capacite: e.target.value })}
                    className="input-field"
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Bâtiment
                  </label>
                  <input
                    type="text"
                    value={formData.batiment}
                    onChange={(e) => setFormData({ ...formData, batiment: e.target.value })}
                    className="input-field"
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Étage
                  </label>
                  <input
                    type="text"
                    value={formData.etage}
                    onChange={(e) => setFormData({ ...formData, etage: e.target.value })}
                    className="input-field"
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Équipements
                  </label>
                  <input
                    type="text"
                    value={formData.equipements}
                    onChange={(e) => setFormData({ ...formData, equipements: e.target.value })}
                    className="input-field"
                    placeholder="Vidéoprojecteur, tableau, etc."
                  />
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

export default Auditoires
