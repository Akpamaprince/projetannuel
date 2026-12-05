package main

import (
	"encoding/json"
	"net/http"
)

type Announcement struct {
	ID          int     `json:"id"`
	UserID      int     `json:"user_id"`
	Title       string  `json:"title"`
	Description string  `json:"description"`
	Category    string  `json:"category"`
	Type        string  `json:"type"`
	Price       float64 `json:"price"`
	Status      string  `json:"status"`
	Location    string  `json:"location"`
}

func getAnnouncementsHandler(w http.ResponseWriter, r *http.Request) {
	rows, err := db.Query(`
		SELECT id, user_id, title, description, category, type, price, status, location
		FROM announcements
		WHERE status = 'validee'
		ORDER BY created_at DESC
		LIMIT 50
	`)
	if err != nil {
		http.Error(w, "Erreur serveur", http.StatusInternalServerError)
		return
	}
	defer rows.Close()

	var announcements []Announcement
	for rows.Next() {
		var a Announcement
		if err := rows.Scan(&a.ID, &a.UserID, &a.Title, &a.Description, &a.Category, &a.Type, &a.Price, &a.Status, &a.Location); err != nil {
			continue
		}
		announcements = append(announcements, a)
	}

	w.Header().Set("Content-Type", "application/json")
	json.NewEncoder(w).Encode(announcements)
}

func createAnnouncementHandler(w http.ResponseWriter, r *http.Request) {
	userID := r.Context().Value("user_id")

	var a Announcement
	if err := json.NewDecoder(r.Body).Decode(&a); err != nil {
		http.Error(w, "Requête invalide", http.StatusBadRequest)
		return
	}

	if a.Title == "" {
		http.Error(w, "Titre requis", http.StatusBadRequest)
		return
	}

	_, err := db.Exec(`
		INSERT INTO announcements (user_id, title, description, category, type, price, location, status)
		VALUES (?, ?, ?, ?, ?, ?, ?, 'en_attente')
	`, userID, a.Title, a.Description, a.Category, a.Type, a.Price, a.Location)

	if err != nil {
		http.Error(w, "Erreur création annonce", http.StatusInternalServerError)
		return
	}

	w.Header().Set("Content-Type", "application/json")
	json.NewEncoder(w).Encode(map[string]string{"message": "Annonce créée (en attente de validation)"})
}
