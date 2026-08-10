import { useState, useEffect } from 'react'
import { Plus, Edit, Trash2, GraduationCap } from 'lucide-react'
import axios from 'axios'

function Promotions() {
  const [promotions, setPromotions] = useState([])
  const [showModal, setShowModal] = useState(false)
  const [editingItem, setEditingItem] = useState(null)
  const [formData, setFormData] = useState({
    nom: '',
    annee: '',
    effectif: '',
    specialite: ''
  })

  useEffect(() => {
    fetchPromotions()
  }, [])

  const fetchPromotions = async () => {
    try {
      const response = await axios.get('/api/promotions')
      setPromotions(response.data.data)
    } catch (error) {
      console.error('Error fetching promotions:', error)
    }
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    try {
      if (editingItem) {
        await axios.put(`/api/promotions/${editingItem.id}`, formData)
      } else {
        await axios.post('/api/promotions', formData)
      }
      fetchPromotions()
      setShowModal(false)
      setEditingItem(null)
      setFormData({ nom: '', annee: '', effectif: '', specialite: '' })
    } catch (error) {
      console.error('Error saving promotion:', error)
    }
  }

  const handleEdit = (item) => {
    setEditingItem(item)
    setFormData({
      nom: item.nom,
      annee: item.annee,
      effectif: item.effectif,
      specialite: item.specialite || ''
    })
    setShowModal(true)
  }

  const handleDelete = async (id) => {
    if (window.confirm('Êtes-vous sûr de vouloir supprimer cette promotion ?')) {
      try {
        await axios.delete(`/api/promotions/${id}`)
        fetchPromotions()
      } catch (error) {
        console.error('Error deleting promotion:', error)
      }
    }
  }

  const handleModalClose = () => {
    setShowModal(false)
    setEditingItem(null)
    setFormData({ nom: '', annee: '', effectif: '', specialite: '' })
  }

  return (
    <div className="page-panel space-y-6">
      <div className="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
          <h1 className="section-title">Gestion des Promotions</h1>
          <p className="mt-2 text-sm text-slate-600 max-w-2xl">
            Centralisez les promotions et visualisez leurs effectifs et spécialités dans un tableau moderne.
          </p>
        </div>
        <button
          onClick={() => setShowModal(true)}
          className="btn-primary inline-flex items-center"
        >
          <Plus className="h-5 w-5 mr-2" />
          Nouvelle Promotion
        </button>
      </div>

      <div className="card">
        <div className="table-container">
          <table className="data-table">
            <thead>
              <tr>
                <th>Nom</th>
                <th>Année</th>
                <th>Effectif</th>
                <th>Spécialité</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              {promotions.map((promotion) => (
                <tr key={promotion.id}>
                  <td className="font-medium">{promotion.nom}</td>
                  <td>{promotion.annee}</td>
                  <td>{promotion.effectif} étudiants</td>
                  <td>{promotion.specialite || '-'}</td>
                  <td>
                    <div className="flex space-x-2">
                      <button
                        onClick={() => handleEdit(promotion)}
                        className="text-blue-600 hover:text-blue-800"
                      >
                        <Edit className="h-5 w-5" />
                      </button>
                      <button
                        onClick={() => handleDelete(promotion.id)}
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
          {promotions.length === 0 && (
            <div className="text-center py-8 text-gray-500">
              Aucune promotion enregistrée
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
                  {editingItem ? 'Modifier' : 'Nouvelle'} Promotion
                </h2>
                <p className="mt-1 text-sm text-slate-500">Gérez les promotions et leur structure.</p>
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
                    placeholder="L1, L2, M1, etc."
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Année *
                  </label>
                  <input
                    type="number"
                    required
                    value={formData.annee}
                    onChange={(e) => setFormData({ ...formData, annee: e.target.value })}
                    className="input-field"
                    placeholder="2024"
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Effectif *
                  </label>
                  <input
                    type="number"
                    required
                    value={formData.effectif}
                    onChange={(e) => setFormData({ ...formData, effectif: e.target.value })}
                    className="input-field"
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Spécialité
                  </label>
                  <input
                    type="text"
                    value={formData.specialite}
                    onChange={(e) => setFormData({ ...formData, specialite: e.target.value })}
                    className="input-field"
                    placeholder="Informatique, Droit, etc."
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

export default Promotions
