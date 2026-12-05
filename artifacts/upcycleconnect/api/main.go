package main

import (
	"database/sql"
	"log"
	"net/http"
	"os"
	"time"

	_ "github.com/go-sql-driver/mysql"
	"github.com/joho/godotenv"
)

var db *sql.DB

func main() {
	// Charger les variables d'environnement
	godotenv.Load()

	// Connexion à la base de données
	dsn := os.Getenv("DB_DSN")
	if dsn == "" {
		dsn = "root:password@tcp(127.0.0.1:3306)/upcycleconnect?parseTime=true"
	}

	var err error
	db, err = sql.Open("mysql", dsn)
	if err != nil {
		log.Fatal("Erreur connexion DB:", err)
	}
	defer db.Close()

	db.SetConnMaxLifetime(time.Minute * 3)
	db.SetMaxOpenConns(10)
	db.SetMaxIdleConns(10)

	if err := db.Ping(); err != nil {
		log.Fatal("Impossible de ping la DB:", err)
	}

	log.Println("Connexion à la base de données réussie")

	// Routes
	mux := http.NewServeMux()

	// Public
	mux.HandleFunc("POST /api/auth/register", registerHandler)
	mux.HandleFunc("POST /api/auth/login", loginHandler)

	// Protégées (exemple)
	mux.HandleFunc("GET /api/me", authMiddleware(meHandler))
	mux.HandleFunc("GET /api/announcements", authMiddleware(getAnnouncementsHandler))
	mux.HandleFunc("POST /api/announcements", authMiddleware(createAnnouncementHandler))

	// Health
	mux.HandleFunc("GET /health", func(w http.ResponseWriter, r *http.Request) {
		w.Write([]byte(`{"status":"ok"}`))
	})

	port := os.Getenv("PORT")
	if port == "" {
		port = "8080"
	}

	log.Printf("API démarrée sur le port %s", port)
	log.Fatal(http.ListenAndServe(":"+port, mux))
}
