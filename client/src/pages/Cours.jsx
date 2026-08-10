import { useState, useEffect } from 'react'
import { Plus, Edit, Trash2, BookOpen } from 'lucide-react'
import axios from 'axios'

function Cours() {
  const [cours, setCours] = useState([])
  const [enseignants, setEnseignants] = useState([])
  const [promotions, setPromotions] = useState([])
  const [showModal, setShowModal] = useState(false)
  const [editingItem, setEditingItem] = useState(null)
  const [formData, setFormData] = useState({
    code: '',
    titre: '',
    volume_horaire: '',
    type_cours: '',
    enseignant_id: '',
    promotion_id: ''
  })

  useEffect(() => {
    fetchData()
  }, [])

  const fetchData = async () => {
    try {
      const [courRes, ensRes, promRes] = await Promise.all([
        axios.get('/api/cours'),
        axios.get('/api/enseignants'),
        axios.get('/api/promotions')
      ])
      setCours(courRes.data.data)
      setEnseignants(ensRes.data.data)
      setPromotions(promRes.data.data)
    } catch (error) {
      console.error('Error fetching data:', error)
    }
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    try {
      if (editingItem) {
        await axios.put(`/api/cours/${editingItem.id}`, formData)
      } else {
        await axios.post('/api/cours', formData)
      }
      fetchData()
      setShowModal(false)
      setEditingItem(null)
      setFormData({ code: '', titre: '', volume_horaire: '', type_cours: '', enseignant_id: '', promotion_id: '' })
    } catch (error) {
      console.error('Error saving cours:', error)
    }
  }

  const handleEdit = (item) => {
    setEditingItem(item)
    setFormData({
      code: item.code,
      titre: item.titre,
      volume_horaire: item.volume_horaire,
      type_cours: item.type_cours || '',
      enseignant_id: item.enseignant_id || '',
      promotion_id: item.promotion_id || ''
    })
    setShowModal(true)
  }

  const handleDelete = async (id) => {
    if (window.confirm('Êtes-vous sûr de vouloir supprimer ce cours ?')) {
      try {
        await axios.delete(`/api/cours/${id}`)
        fetchData()
      } catch (error) {
        console.error('Error deleting cours:', error)
      }
    }
  }

  const handleModalClose = () => {
    setShowModal(false)
    setEditingItem(null)
    setFormData({ code: '', titre: '', volume_horaire: '', type_cours: '', enseignant_id: '', promotion_id: '' })
  }

  return (
    <div className="page-panel space-y-6">
      <div className="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
          <h1 className="section-title">Gestion des Cours</h1>
          <p className="mt-2 text-sm text-slate-600 max-w-2xl">
            Pilotez les cours, associez les enseignants et promotions et organisez facilement la programmation.
          </p>
        </div>
        <button
          onClick={() => setShowModal(true)}
          className="btn-primary inline-flex items-center"
        >
          <Plus className="h-5 w-5 mr-2" />
          Nouveau Cours
        </button>
      </div>

      <div className="card">
        <div className="table-container">
          <table className="data-table">
            <thead>
              <tr>
                <th>Code</th>
                <th>Titre</th>
                <th>Volume Horaire</th>
                <th>Type</th>
                <th>Enseignant</th>
                <th>Promotion</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              {cours.map((cour) => (
                <tr key={cour.id}>
                  <td className="font-medium">{cour.code}</td>
                  <td>{cour.titre}</td>
                  <td>{cour.volume_horaire}h</td>
                  <td>{cour.type_cours || '-'}</td>
                  <td>{cour.enseignant_nom ? `${cour.enseignant_prenom} ${cour.enseignant_nom}` : '-'}</td>
                  <td>{cour.promotion_nom || '-'}</td>
                  <td>
                    <div className="flex space-x-2">
                      <button
                        onClick={() => handleEdit(cour)}
                        className="text-blue-600 hover:text-blue-800"
                      >
                        <Edit className="h-5 w-5" />
                      </button>
                      <button
                        onClick={() => handleDelete(cour.id)}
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
          {cours.length === 0 && (
            <div className="text-center py-8 text-gray-500">
              Aucun cours enregistré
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
                  {editingItem ? 'Modifier' : 'Nouveau'} Cours
                </h2>
                <p className="mt-1 text-sm text-slate-500">Ajoutez ou mettez à jour les informations du cours.</p>
              </div>
              <button type="button" onClick={handleModalClose} className="text-slate-400 hover:text-slate-700">
                ✕
              </button>
            </div>
            <form onSubmit={handleSubmit}>
              <div className="space-y-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Code *
                  </label>
                  <input
                    type="text"
                    required
                    value={formData.code}
                    onChange={(e) => setFormData({ ...formData, code: e.target.value })}
                    className="input-field"
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Titre *
                  </label>
                  <input
                    type="text"
                    required
                    value={formData.titre}
                    onChange={(e) => setFormData({ ...formData, titre: e.target.value })}
                    className="input-field"
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Volume Horaire *
                  </label>
                  <input
                    type="number"
                    required
                    value={formData.volume_horaire}
                    onChange={(e) => setFormData({ ...formData, volume_horaire: e.target.value })}
                    className="input-field"
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Type de cours
                  </label>
                  <select
                    value={formData.type_cours}
                    onChange={(e) => setFormData({ ...formData, type_cours: e.target.value })}
                    className="input-field"
                  >
                    <option value="">Sélectionner...</option>
                    <option value="CM">CM (Cours Magistral)</option>
                    <option value="TD">TD (Travaux Dirigés)</option>
                    <option value="TP">TP (Travaux Pratiques)</option>
                  </select>
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Enseignant
                  </label>
                  <select
                    value={formData.enseignant_id}
                    onChange={(e) => setFormData({ ...formData, enseignant_id: e.target.value })}
                    className="input-field"
                  >
                    <option value="">Sélectionner...</option>
                    {enseignants.map((ens) => (
                      <option key={ens.id} value={ens.id}>
                        {ens.prenom} {ens.nom}
                      </option>
                    ))}
                  </select>
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">
                    Promotion
                  </label>
                  <select
                    value={formData.promotion_id}
                    onChange={(e) => setFormData({ ...formData, promotion_id: e.target.value })}
                    className="input-field"
                  >
                    <option value="">Sélectionner...</option>
                    {promotions.map((prom) => (
                      <option key={prom.id} value={prom.id}>
                        {prom.nom} ({prom.annee})
                      </option>
                    ))}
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

export default Cours
