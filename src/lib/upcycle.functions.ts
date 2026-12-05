import { createServerFn } from "@tanstack/react-start";
import { getSql } from "@/lib/db";
import { authMiddleware } from "@/lib/auth/middleware";

export type Profile = {
  firstName: string;
  lastName: string;
  role: string;
};

export type Conteneur = {
  id: number;
  nom: string;
  description: string;
  capacite: number;
  localisation: string;
  statut: string;
};

export type Annonce = {
  id: number;
  titre: string;
  description: string;
  categorie: string;
  quantite: number;
};

export type Projet = {
  id: number;
  titre: string;
  description: string;
  materiaux: string;
  statut: string;
};

export type Depot = {
  id: number;
  objet: string;
  poidsKg: number;
  conteneurId: number | null;
};

export type PlanningItem = {
  id: number;
  titre: string;
  jour: string;
  heure: string;
};

export type Snapshot = {
  profile: Profile;
  conteneurs: Conteneur[];
  annonces: Annonce[];
  projets: Projet[];
  depots: Depot[];
  planning: PlanningItem[];
  score: number;
};

const ROLES = ["particulier", "professionnel", "salarie", "admin"] as const;

function clean(value: string, max = 180) {
  return value.trim().slice(0, max);
}

export const loadSnapshot = createServerFn({ method: "GET" })
  .middleware([authMiddleware])
  .handler(async ({ context }): Promise<Snapshot> => {
    const sql = await getSql();
    const uid = context.userId;
    await sql`insert into profiles (user_id) values (${uid}) on conflict (user_id) do nothing`;

    const profiles = await sql<{
      first_name: string;
      last_name: string;
      role: string;
    }>`select first_name, last_name, role from profiles where user_id = ${uid}`;
    const p = profiles[0];

    const conteneurs = await sql<{
      id: number;
      nom: string;
      description: string;
      capacite: number;
      localisation: string;
      statut: string;
    }>`select id, nom, description, capacite, localisation, statut from conteneurs where user_id = ${uid} order by id desc`;

    const annonces = await sql<{
      id: number;
      titre: string;
      description: string;
      categorie: string;
      quantite: number;
    }>`select id, titre, description, categorie, quantite from annonces where user_id = ${uid} order by id desc`;

    const projets = await sql<{
      id: number;
      titre: string;
      description: string;
      materiaux: string;
      statut: string;
    }>`select id, titre, description, materiaux, statut from projets where user_id = ${uid} order by id desc`;

    const depots = await sql<{
      id: number;
      objet: string;
      poids_kg: number;
      conteneur_id: number | null;
    }>`select id, objet, poids_kg, conteneur_id from depots where user_id = ${uid} order by id desc`;

    const planning = await sql<{
      id: number;
      titre: string;
      jour: string;
      heure: string;
    }>`select id, titre, jour, heure from planning where user_id = ${uid} order by jour asc, heure asc`;

    const realised = projets.filter((item) => item.statut === "realise").length;
    const kilos = depots.reduce((sum, item) => sum + Number(item.poids_kg), 0);
    const score = realised * 25 + depots.length * 8 + kilos * 2 + annonces.length * 3;

    return {
      profile: {
        firstName: p?.first_name ?? "",
        lastName: p?.last_name ?? "",
        role: p?.role ?? "particulier",
      },
      conteneurs,
      annonces,
      projets,
      depots: depots.map((d) => ({
        id: d.id,
        objet: d.objet,
        poidsKg: Number(d.poids_kg),
        conteneurId: d.conteneur_id,
      })),
      planning,
      score,
    };
  });

export const saveProfile = createServerFn({ method: "POST" })
  .middleware([authMiddleware])
  .validator((input: { firstName: string; lastName: string; role: string }) => ({
    firstName: clean(input.firstName ?? "", 80),
    lastName: clean(input.lastName ?? "", 80),
    role: ROLES.includes(input.role as (typeof ROLES)[number]) ? input.role : "particulier",
  }))
  .handler(async ({ context, data }) => {
    const sql = await getSql();
    await sql`
      insert into profiles (user_id, first_name, last_name, role)
      values (${context.userId}, ${data.firstName}, ${data.lastName}, ${data.role})
      on conflict (user_id) do update
      set first_name = ${data.firstName}, last_name = ${data.lastName}, role = ${data.role}
    `;
  });

export const addConteneur = createServerFn({ method: "POST" })
  .middleware([authMiddleware])
  .validator((input: { nom: string; description: string; capacite: number; localisation: string }) => ({
    nom: clean(input.nom ?? "", 100),
    description: clean(input.description ?? "", 400),
    capacite: Math.max(1, Math.min(500, Number(input.capacite) || 10)),
    localisation: clean(input.localisation ?? "", 160),
  }))
  .handler(async ({ context, data }) => {
    if (!data.nom) throw new Error("Nom requis");
    const sql = await getSql();
    await sql`
      insert into conteneurs (user_id, nom, description, capacite, localisation)
      values (${context.userId}, ${data.nom}, ${data.description}, ${data.capacite}, ${data.localisation})
    `;
  });

export const deleteConteneur = createServerFn({ method: "POST" })
  .middleware([authMiddleware])
  .validator((id: number) => Number(id))
  .handler(async ({ context, data: id }) => {
    const sql = await getSql();
    await sql`delete from conteneurs where id = ${id} and user_id = ${context.userId}`;
  });

export const addAnnonce = createServerFn({ method: "POST" })
  .middleware([authMiddleware])
  .validator((input: { titre: string; description: string; categorie: string; quantite: number }) => ({
    titre: clean(input.titre ?? "", 120),
    description: clean(input.description ?? "", 400),
    categorie: clean(input.categorie ?? "objet", 40) || "objet",
    quantite: Math.max(1, Math.min(999, Number(input.quantite) || 1)),
  }))
  .handler(async ({ context, data }) => {
    if (!data.titre) throw new Error("Titre requis");
    const sql = await getSql();
    await sql`
      insert into annonces (user_id, titre, description, categorie, quantite)
      values (${context.userId}, ${data.titre}, ${data.description}, ${data.categorie}, ${data.quantite})
    `;
  });

export const deleteAnnonce = createServerFn({ method: "POST" })
  .middleware([authMiddleware])
  .validator((id: number) => Number(id))
  .handler(async ({ context, data: id }) => {
    const sql = await getSql();
    await sql`delete from annonces where id = ${id} and user_id = ${context.userId}`;
  });

export const addProjet = createServerFn({ method: "POST" })
  .middleware([authMiddleware])
  .validator((input: { titre: string; description: string; materiaux: string }) => ({
    titre: clean(input.titre ?? "", 120),
    description: clean(input.description ?? "", 500),
    materiaux: clean(input.materiaux ?? "", 200),
  }))
  .handler(async ({ context, data }) => {
    if (!data.titre) throw new Error("Titre requis");
    const sql = await getSql();
    await sql`
      insert into projets (user_id, titre, description, materiaux)
      values (${context.userId}, ${data.titre}, ${data.description}, ${data.materiaux})
    `;
  });

export const setProjetStatut = createServerFn({ method: "POST" })
  .middleware([authMiddleware])
  .validator((input: { id: number; statut: string }) => ({
    id: Number(input.id),
    statut: ["idee", "en_cours", "realise"].includes(input.statut) ? input.statut : "idee",
  }))
  .handler(async ({ context, data }) => {
    const sql = await getSql();
    await sql`update projets set statut = ${data.statut} where id = ${data.id} and user_id = ${context.userId}`;
  });

export const deleteProjet = createServerFn({ method: "POST" })
  .middleware([authMiddleware])
  .validator((id: number) => Number(id))
  .handler(async ({ context, data: id }) => {
    const sql = await getSql();
    await sql`delete from projets where id = ${id} and user_id = ${context.userId}`;
  });

export const addDepot = createServerFn({ method: "POST" })
  .middleware([authMiddleware])
  .validator((input: { objet: string; poidsKg: number; conteneurId: number | null }) => ({
    objet: clean(input.objet ?? "", 120),
    poidsKg: Math.max(1, Math.min(200, Number(input.poidsKg) || 1)),
    conteneurId: input.conteneurId ? Number(input.conteneurId) : null,
  }))
  .handler(async ({ context, data }) => {
    if (!data.objet) throw new Error("Objet requis");
    const sql = await getSql();
    await sql`
      insert into depots (user_id, conteneur_id, objet, poids_kg)
      values (${context.userId}, ${data.conteneurId}, ${data.objet}, ${data.poidsKg})
    `;
  });

export const addPlanning = createServerFn({ method: "POST" })
  .middleware([authMiddleware])
  .validator((input: { titre: string; jour: string; heure: string }) => ({
    titre: clean(input.titre ?? "", 140),
    jour: /^\d{4}-\d{2}-\d{2}$/.test(input.jour ?? "") ? input.jour : "",
    heure: /^\d{2}:\d{2}$/.test(input.heure ?? "") ? input.heure : "10:00",
  }))
  .handler(async ({ context, data }) => {
    if (!data.titre || !data.jour) throw new Error("Titre et date requis");
    const sql = await getSql();
    await sql`
      insert into planning (user_id, titre, jour, heure)
      values (${context.userId}, ${data.titre}, ${data.jour}, ${data.heure})
    `;
  });

export const deletePlanning = createServerFn({ method: "POST" })
  .middleware([authMiddleware])
  .validator((id: number) => Number(id))
  .handler(async ({ context, data: id }) => {
    const sql = await getSql();
    await sql`delete from planning where id = ${id} and user_id = ${context.userId}`;
  });
