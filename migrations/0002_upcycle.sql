create table if not exists profiles (
  user_id text primary key,
  first_name text not null default '',
  last_name text not null default '',
  role text not null default 'particulier',
  created_at timestamptz not null default now()
);

create table if not exists conteneurs (
  id serial primary key,
  user_id text not null,
  nom text not null,
  description text not null default '',
  capacite int not null default 10,
  localisation text not null default '',
  statut text not null default 'disponible',
  created_at timestamptz not null default now()
);
create index if not exists conteneurs_user_idx on conteneurs (user_id);

create table if not exists annonces (
  id serial primary key,
  user_id text not null,
  titre text not null,
  description text not null default '',
  categorie text not null default 'objet',
  quantite int not null default 1,
  created_at timestamptz not null default now()
);
create index if not exists annonces_user_idx on annonces (user_id);

create table if not exists projets (
  id serial primary key,
  user_id text not null,
  titre text not null,
  description text not null default '',
  materiaux text not null default '',
  statut text not null default 'idee',
  created_at timestamptz not null default now()
);
create index if not exists projets_user_idx on projets (user_id);

create table if not exists depots (
  id serial primary key,
  user_id text not null,
  conteneur_id int,
  objet text not null,
  poids_kg int not null default 1,
  created_at timestamptz not null default now()
);
create index if not exists depots_user_idx on depots (user_id);

create table if not exists planning (
  id serial primary key,
  user_id text not null,
  titre text not null,
  jour text not null,
  heure text not null default '10:00',
  created_at timestamptz not null default now()
);
create index if not exists planning_user_idx on planning (user_id);
