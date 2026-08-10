import { useState, useEffect } from 'react'
import { Plus, Edit, Trash2, Users } from 'lucide-react'
import axios from 'axios'

function Enseignants() {
  const [enseignants, setEnseignants] = useState([])
  const [showModal, setShowModal] = useState(false)
  const [editingItem, setEditingItem] = useState(null)
  const [formData, setFormData] = useState({
    nom: '',
    prenom: '',
    email: '',
    telephone: '',
    departement: ''
  })

  useEffect(() => {
    fetchEnseignants()
  }, [])

  const fetchEnseignants = async () => {
    try {
      const response = await axios.get('/api/enseignants')
      setEnseignants(response.data.data)
    } catch (error) {
      console.error('Error fetching enseignants:', error)
    }
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    try {
      if (editingItem) {
        await axios.put(`/api/enseignants/${editingItem.id}`, formData)
      } else {
        await axios.post('/api/enseignants', formData)
      }
      fetchEnseignants()
      setShowModal(false)
      setEditingItem(null)
      setFormData({ nom: '', prenom: '', email: '', telephone: '', departement: '' })
    } catch (error) {
      console.error('Error saving enseignant:', error)
    }
  }

  const handleEdit = (item) => {
    setEditingItem(item)
    setFormData({
      nom: item.nom,
      prenom: item.prenom,
      email: item.email || '',
      telephone: item.telephone || '',
      departement: item.departement || ''
    })
    setShowModal(true)
  }

  const handleDelete = async (id) => {
    if (window.confirm('Êtes-vous sûr de vouloir supprimer cet enseignant ?')) {
      try {
        await axios.delete(`/api/enseignants/${id}`)
        fetchEnseignants()
      } catch (error) {
        console.error('Error deleting enseignant:', error)
      }
    }
  }

  const handleModalClose = () => {
    setShowModal(false)
    setEditingItem(null)
    setFormData({ nom: '', prenom: '', email: '', telephone: '', departement: '' })
  }

  return (
    <div className="page-panel space-y-6">
      <div className="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
          <h1 className="section-title">Gestion des Enseignants</h1>
          <p className="mt-2 text-sm text-slate-600 max-w-2xl">
            Suivez les enseignants, leurs contacts et départements dans une interface pratique et responsive.
          </p>
        </div>
        <button
          onClick={() => setShowModal(true)}
          className="btn-primary inline-flex items-center"
        >
          <Plus className="h-5 w-5 mr-2" />
          Nouvel Enseignant
        </button>
      </div>

      <div className="card">
        <div className="table-container">
          <table className="data-table">
            <thead>
              <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Département</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              {enseignants.map((enseignant) => (
                <tr key={enseignant.id}>
                  <td className="font-medium">{enseignant.nom}</td>
                  <td>{enseignant.prenom}</td>
                  <td>{enseignant.email || '-'}</td>
                  <td>{enseignant.telephone || '-'}</td>
                  <td>{enseignant.departement || '-'}</td>
                  <td>
                    <div className="flex space-x-2">
                      <button
                        onClick={() => handleEdit(enseignant)}
                        className="text-blue-600 hover:text-blue-800"
                      >
                        <Edit className="h-5 w-5" />
                      </button>
                      <button
                        onClick={() => handleDelete(enseignant.id)}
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
          {enseignants.length === 0 && (
            <div className="text-center py-8 text-gray-500">
              Aucun enseignant enregistré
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
                  {editingItem ? 'Modifier' : 'Nouvel'} Enseignant
                </h2>
                <p className="mt-1 text-sm text-slate-500">Enregistrez les informations du personnel enseignant.</p>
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
                    Prénom *
                  </label>
                  <input
                    type="text"
                    required
                    value={formData.prenom}
                    onChange={(e) => setFormData({ ...formData, prenom: e.target.value })}
                    className="input-field"
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Email
                  </label>
                  <input
                    type="email"
                    value={formData.email}
                    onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                    className="input-field"
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Téléphone
                  </label>
                  <input
                    type="tel"
                    value={formData.telephone}
                    onChange={(e) => setFormData({ ...formData, telephone: e.target.value })}
                    className="input-field"
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Département
                  </label>
                  <input
                    type="text"
                    value={formData.departement}
                    onChange={(e) => setFormData({ ...formData, departement: e.target.value })}
                    className="input-field"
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

export default Enseignants
