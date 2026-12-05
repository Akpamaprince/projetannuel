import { useCallback, useEffect, useState } from "react";
import { Link } from "@tanstack/react-router";
import { Box, CalendarDays, LayoutDashboard, Leaf, Megaphone, Plus, Recycle, Trash2 } from "lucide-react";
import { UserButton } from "@/lib/auth/gates";
import { useCurrentUser } from "@/lib/auth/use-current-user";
import {
  addAnnonce,
  addConteneur,
  addDepot,
  addPlanning,
  addProjet,
  deleteAnnonce,
  deleteConteneur,
  deletePlanning,
  deleteProjet,
  loadSnapshot,
  saveProfile,
  setProjetStatut,
  type Snapshot,
} from "@/lib/upcycle.functions";

const TABS = [
  { id: "board", label: "Tableau", icon: LayoutDashboard },
  { id: "boxes", label: "Conteneurs", icon: Box },
  { id: "ads", label: "Annonces", icon: Megaphone },
  { id: "projects", label: "Projets", icon: Leaf },
  { id: "plan", label: "Planning", icon: CalendarDays },
  { id: "catalog", label: "Catalogue", icon: Recycle },
] as const;

type TabId = (typeof TABS)[number]["id"];

const CATALOG = [
  { name: "Bois", idea: "Étagère, cadre, jeu de plateau." },
  { name: "Textile", idea: "Coussin, sac, patchwork." },
  { name: "Verre", idea: "Luminaire, vase, mosaïque." },
  { name: "Métal", idea: "Support, lampe, outil." },
  { name: "Plastique dur", idea: "Boîte, jardinière, signalétique." },
];

const ROLE_LABEL: Record<string, string> = {
  particulier: "Particulier",
  professionnel: "Professionnel",
  salarie: "Salarié",
  admin: "Admin",
};

export function Workspace() {
  const user = useCurrentUser();
  const [tab, setTab] = useState<TabId>("board");
  const [data, setData] = useState<Snapshot | null>(null);
  const [error, setError] = useState("");

  const refresh = useCallback(async () => {
    try {
      const next = await loadSnapshot();
      setData(next);
      setError("");
    } catch (err) {
      setError(err instanceof Error ? err.message : "Chargement impossible");
    }
  }, []);

  useEffect(() => {
    void refresh();
  }, [refresh]);

  return (
    <div className="mx-auto min-h-screen max-w-6xl px-4 py-5">
      <header className="flex flex-wrap items-center justify-between gap-3">
        <Link to="/" className="flex items-center gap-2 font-semibold">
          <span className="grid h-9 w-9 place-items-center rounded-full bg-primary text-primary-ink">
            <Recycle className="h-4 w-4" />
          </span>
          UpcycleConnect
        </Link>
        <div className="flex items-center gap-3 text-sm">
          <span className="hidden text-muted sm:inline">{user?.displayName}</span>
          {data && (
            <span className="rounded-full bg-primary px-3 py-1 text-primary-ink">
              {ROLE_LABEL[data.profile.role] ?? data.profile.role}
            </span>
          )}
          <UserButton />
        </div>
      </header>

      <nav className="mt-5 flex gap-2 overflow-x-auto pb-1">
        {TABS.map((item) => (
          <button
            key={item.id}
            type="button"
            onClick={() => setTab(item.id)}
            className={`inline-flex shrink-0 items-center gap-2 rounded-full px-4 py-2 text-sm ${
              tab === item.id ? "bg-ink text-primary-ink" : "border border-border bg-surface"
            }`}
          >
            <item.icon className="h-4 w-4" />
            {item.label}
          </button>
        ))}
      </nav>

      {error && <p className="mt-4 text-sm text-clay">{error}</p>}
      {!data && !error && <p className="mt-8 text-muted">Chargement de ton espace…</p>}

      {data && tab === "board" && <Board data={data} onSaved={refresh} />}
      {data && tab === "boxes" && <Boxes data={data} onSaved={refresh} />}
      {data && tab === "ads" && <Ads data={data} onSaved={refresh} />}
      {data && tab === "projects" && <Projects data={data} onSaved={refresh} />}
      {data && tab === "plan" && <Plan data={data} onSaved={refresh} />}
      {data && tab === "catalog" && <Catalog />}
    </div>
  );
}

function Board({ data, onSaved }: { data: Snapshot; onSaved: () => Promise<void> }) {
  const [firstName, setFirstName] = useState(data.profile.firstName);
  const [lastName, setLastName] = useState(data.profile.lastName);
  const [role, setRole] = useState(data.profile.role);
  const [objet, setObjet] = useState("");
  const [poids, setPoids] = useState("2");
  const [box, setBox] = useState("");

  return (
    <section className="mt-6 grid gap-4 lg:grid-cols-[1.1fr_0.9fr]">
      <article className="rounded-card border border-border bg-surface p-6">
        <p className="text-sm text-muted">Score matière</p>
        <p className="display text-6xl text-primary">{data.score}</p>
        <p className="mt-2 max-w-md text-sm leading-relaxed text-muted">
          25 pts par projet réalisé, 8 pts par dépôt, 2 pts par kilo, 3 pts par annonce.
        </p>
        <dl className="mt-6 grid grid-cols-2 gap-3 text-sm sm:grid-cols-4">
          <Stat label="Box" value={data.conteneurs.length} />
          <Stat label="Dépôts" value={data.depots.length} />
          <Stat label="Annonces" value={data.annonces.length} />
          <Stat label="Projets" value={data.projets.length} />
        </dl>
      </article>

      <div className="grid gap-4">
        <form
          className="rounded-card border border-border bg-surface p-5"
          onSubmit={async (event) => {
            event.preventDefault();
            await saveProfile({ data: { firstName, lastName, role } });
            await onSaved();
          }}
        >
          <h2 className="text-2xl">Profil</h2>
          <div className="mt-3 grid gap-2 sm:grid-cols-2">
            <input className="rounded-xl border border-border bg-bg px-3 py-2" value={firstName} onChange={(e) => setFirstName(e.target.value)} placeholder="Prénom" />
            <input className="rounded-xl border border-border bg-bg px-3 py-2" value={lastName} onChange={(e) => setLastName(e.target.value)} placeholder="Nom" />
            <select className="rounded-xl border border-border bg-bg px-3 py-2 sm:col-span-2" value={role} onChange={(e) => setRole(e.target.value)}>
              <option value="particulier">Particulier</option>
              <option value="professionnel">Professionnel</option>
              <option value="salarie">Salarié</option>
              <option value="admin">Admin</option>
            </select>
          </div>
          <button className="mt-3 rounded-full bg-ink px-4 py-2 text-sm text-primary-ink" type="submit">
            Enregistrer
          </button>
        </form>

        <form
          className="rounded-card border border-border bg-surface p-5"
          onSubmit={async (event) => {
            event.preventDefault();
            await addDepot({
              data: { objet, poidsKg: Number(poids), conteneurId: box ? Number(box) : null },
            });
            setObjet("");
            await onSaved();
          }}
        >
          <h2 className="text-2xl">Nouveau dépôt</h2>
          <div className="mt-3 grid gap-2">
            <input required className="rounded-xl border border-border bg-bg px-3 py-2" value={objet} onChange={(e) => setObjet(e.target.value)} placeholder="Objet déposé" />
            <div className="grid grid-cols-2 gap-2">
              <input className="rounded-xl border border-border bg-bg px-3 py-2" type="number" min={1} value={poids} onChange={(e) => setPoids(e.target.value)} />
              <select className="rounded-xl border border-border bg-bg px-3 py-2" value={box} onChange={(e) => setBox(e.target.value)}>
                <option value="">Sans box</option>
                {data.conteneurs.map((item) => (
                  <option key={item.id} value={item.id}>
                    {item.nom}
                  </option>
                ))}
              </select>
            </div>
          </div>
          <button className="mt-3 inline-flex items-center gap-2 rounded-full bg-primary px-4 py-2 text-sm text-primary-ink" type="submit">
            <Plus className="h-4 w-4" /> Déposer
          </button>
        </form>
      </div>
    </section>
  );
}

function Boxes({ data, onSaved }: { data: Snapshot; onSaved: () => Promise<void> }) {
  const [nom, setNom] = useState("");
  const [localisation, setLocalisation] = useState("");
  const [capacite, setCapacite] = useState("20");
  const [description, setDescription] = useState("");

  return (
    <section className="mt-6 grid gap-4 lg:grid-cols-[0.8fr_1.2fr]">
      <form
        className="rounded-card border border-border bg-surface p-5"
        onSubmit={async (event) => {
          event.preventDefault();
          await addConteneur({ data: { nom, localisation, capacite: Number(capacite), description } });
          setNom("");
          setDescription("");
          await onSaved();
        }}
      >
        <h2 className="text-2xl">Nouvelle box</h2>
        <div className="mt-3 grid gap-2">
          <input required className="rounded-xl border border-border bg-bg px-3 py-2" placeholder="Nom" value={nom} onChange={(e) => setNom(e.target.value)} />
          <input className="rounded-xl border border-border bg-bg px-3 py-2" placeholder="Lieu" value={localisation} onChange={(e) => setLocalisation(e.target.value)} />
          <input className="rounded-xl border border-border bg-bg px-3 py-2" type="number" min={1} value={capacite} onChange={(e) => setCapacite(e.target.value)} />
          <textarea className="min-h-24 rounded-xl border border-border bg-bg px-3 py-2" placeholder="Description" value={description} onChange={(e) => setDescription(e.target.value)} />
        </div>
        <button className="mt-3 rounded-full bg-primary px-4 py-2 text-sm text-primary-ink" type="submit">
          Créer
        </button>
      </form>
      <ul className="grid gap-3">
        {data.conteneurs.length === 0 && <Empty text="Aucune box pour l'instant." />}
        {data.conteneurs.map((item) => (
          <li key={item.id} className="flex items-start justify-between gap-3 rounded-card border border-border bg-surface p-4">
            <div>
              <p className="font-medium">{item.nom}</p>
              <p className="text-sm text-muted">
                {item.localisation || "Lieu non précisé"} · {item.capacite} places · {item.statut}
              </p>
              {item.description && <p className="mt-1 text-sm">{item.description}</p>}
            </div>
            <IconButton
              label="Supprimer"
              onClick={async () => {
                await deleteConteneur({ data: item.id });
                await onSaved();
              }}
            />
          </li>
        ))}
      </ul>
    </section>
  );
}

function Ads({ data, onSaved }: { data: Snapshot; onSaved: () => Promise<void> }) {
  const [titre, setTitre] = useState("");
  const [categorie, setCategorie] = useState("bois");
  const [quantite, setQuantite] = useState("1");
  const [description, setDescription] = useState("");

  return (
    <section className="mt-6 grid gap-4 lg:grid-cols-[0.8fr_1.2fr]">
      <form
        className="rounded-card border border-border bg-surface p-5"
        onSubmit={async (event) => {
          event.preventDefault();
          await addAnnonce({ data: { titre, categorie, quantite: Number(quantite), description } });
          setTitre("");
          setDescription("");
          await onSaved();
        }}
      >
        <h2 className="text-2xl">Annonce</h2>
        <div className="mt-3 grid gap-2">
          <input required className="rounded-xl border border-border bg-bg px-3 py-2" placeholder="Titre" value={titre} onChange={(e) => setTitre(e.target.value)} />
          <select className="rounded-xl border border-border bg-bg px-3 py-2" value={categorie} onChange={(e) => setCategorie(e.target.value)}>
            {CATALOG.map((item) => (
              <option key={item.name} value={item.name.toLowerCase()}>
                {item.name}
              </option>
            ))}
          </select>
          <input className="rounded-xl border border-border bg-bg px-3 py-2" type="number" min={1} value={quantite} onChange={(e) => setQuantite(e.target.value)} />
          <textarea className="min-h-24 rounded-xl border border-border bg-bg px-3 py-2" placeholder="Détail" value={description} onChange={(e) => setDescription(e.target.value)} />
        </div>
        <button className="mt-3 rounded-full bg-primary px-4 py-2 text-sm text-primary-ink" type="submit">
          Publier
        </button>
      </form>
      <ul className="grid gap-3">
        {data.annonces.length === 0 && <Empty text="Pas encore d'annonce." />}
        {data.annonces.map((item) => (
          <li key={item.id} className="flex items-start justify-between gap-3 rounded-card border border-border bg-surface p-4">
            <div>
              <p className="font-medium">{item.titre}</p>
              <p className="text-sm text-muted">
                {item.categorie} · ×{item.quantite}
              </p>
              {item.description && <p className="mt-1 text-sm">{item.description}</p>}
            </div>
            <IconButton
              label="Supprimer"
              onClick={async () => {
                await deleteAnnonce({ data: item.id });
                await onSaved();
              }}
            />
          </li>
        ))}
      </ul>
    </section>
  );
}

function Projects({ data, onSaved }: { data: Snapshot; onSaved: () => Promise<void> }) {
  const [titre, setTitre] = useState("");
  const [materiaux, setMateriaux] = useState("");
  const [description, setDescription] = useState("");

  return (
    <section className="mt-6 grid gap-4 lg:grid-cols-[0.8fr_1.2fr]">
      <form
        className="rounded-card border border-border bg-surface p-5"
        onSubmit={async (event) => {
          event.preventDefault();
          await addProjet({ data: { titre, materiaux, description } });
          setTitre("");
          setMateriaux("");
          setDescription("");
          await onSaved();
        }}
      >
        <h2 className="text-2xl">Projet upcycling</h2>
        <div className="mt-3 grid gap-2">
          <input required className="rounded-xl border border-border bg-bg px-3 py-2" placeholder="Titre" value={titre} onChange={(e) => setTitre(e.target.value)} />
          <input className="rounded-xl border border-border bg-bg px-3 py-2" placeholder="Matériaux" value={materiaux} onChange={(e) => setMateriaux(e.target.value)} />
          <textarea className="min-h-24 rounded-xl border border-border bg-bg px-3 py-2" placeholder="Intention" value={description} onChange={(e) => setDescription(e.target.value)} />
        </div>
        <button className="mt-3 rounded-full bg-primary px-4 py-2 text-sm text-primary-ink" type="submit">
          Ajouter
        </button>
      </form>
      <ul className="grid gap-3">
        {data.projets.length === 0 && <Empty text="Aucun projet. Une idée suffit pour commencer." />}
        {data.projets.map((item) => (
          <li key={item.id} className="rounded-card border border-border bg-surface p-4">
            <div className="flex items-start justify-between gap-3">
              <div>
                <p className="font-medium">{item.titre}</p>
                <p className="text-sm text-muted">{item.materiaux || "Matériaux à préciser"}</p>
              </div>
              <IconButton
                label="Supprimer"
                onClick={async () => {
                  await deleteProjet({ data: item.id });
                  await onSaved();
                }}
              />
            </div>
            {item.description && <p className="mt-2 text-sm">{item.description}</p>}
            <div className="mt-3 flex flex-wrap gap-2">
              {(["idee", "en_cours", "realise"] as const).map((statut) => (
                <button
                  key={statut}
                  type="button"
                  onClick={async () => {
                    await setProjetStatut({ data: { id: item.id, statut } });
                    await onSaved();
                  }}
                  className={`rounded-full px-3 py-1 text-sm ${
                    item.statut === statut ? "bg-clay text-primary-ink" : "border border-border"
                  }`}
                >
                  {statut === "idee" ? "Idée" : statut === "en_cours" ? "En cours" : "Réalisé"}
                </button>
              ))}
            </div>
          </li>
        ))}
      </ul>
    </section>
  );
}

function Plan({ data, onSaved }: { data: Snapshot; onSaved: () => Promise<void> }) {
  const [titre, setTitre] = useState("");
  const [jour, setJour] = useState("");
  const [heure, setHeure] = useState("10:00");

  return (
    <section className="mt-6 grid gap-4 lg:grid-cols-[0.8fr_1.2fr]">
      <form
        className="rounded-card border border-border bg-surface p-5"
        onSubmit={async (event) => {
          event.preventDefault();
          await addPlanning({ data: { titre, jour, heure } });
          setTitre("");
          await onSaved();
        }}
      >
        <h2 className="text-2xl">Passage</h2>
        <div className="mt-3 grid gap-2">
          <input required className="rounded-xl border border-border bg-bg px-3 py-2" placeholder="Collecte, atelier…" value={titre} onChange={(e) => setTitre(e.target.value)} />
          <input required className="rounded-xl border border-border bg-bg px-3 py-2" type="date" value={jour} onChange={(e) => setJour(e.target.value)} />
          <input className="rounded-xl border border-border bg-bg px-3 py-2" type="time" value={heure} onChange={(e) => setHeure(e.target.value)} />
        </div>
        <button className="mt-3 rounded-full bg-primary px-4 py-2 text-sm text-primary-ink" type="submit">
          Planifier
        </button>
      </form>
      <ul className="grid gap-3">
        {data.planning.length === 0 && <Empty text="Le planning est vide." />}
        {data.planning.map((item) => (
          <li key={item.id} className="flex items-center justify-between gap-3 rounded-card border border-border bg-surface p-4">
            <div>
              <p className="font-medium">{item.titre}</p>
              <p className="text-sm text-muted">
                {item.jour} · {item.heure}
              </p>
            </div>
            <IconButton
              label="Supprimer"
              onClick={async () => {
                await deletePlanning({ data: item.id });
                await onSaved();
              }}
            />
          </li>
        ))}
      </ul>
    </section>
  );
}

function Catalog() {
  return (
    <section className="mt-6 grid gap-3 sm:grid-cols-2">
      {CATALOG.map((item) => (
        <article key={item.name} className="rounded-card border border-border bg-surface p-5">
          <h2 className="text-2xl">{item.name}</h2>
          <p className="mt-2 text-muted">{item.idea}</p>
        </article>
      ))}
    </section>
  );
}

function Stat({ label, value }: { label: string; value: number }) {
  return (
    <div className="rounded-xl bg-bg px-3 py-3">
      <p className="text-2xl font-semibold">{value}</p>
      <p className="text-muted">{label}</p>
    </div>
  );
}

function Empty({ text }: { text: string }) {
  return <p className="rounded-card border border-dashed border-border p-6 text-sm text-muted">{text}</p>;
}

function IconButton({ label, onClick }: { label: string; onClick: () => void }) {
  return (
    <button type="button" aria-label={label} onClick={onClick} className="rounded-full border border-border p-2 text-muted">
      <Trash2 className="h-4 w-4" />
    </button>
  );
}
