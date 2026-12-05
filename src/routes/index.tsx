import { createFileRoute, Link } from "@tanstack/react-router";
import { Box, CalendarDays, Leaf, Megaphone, Recycle } from "lucide-react";
import { SignedIn, SignedOut } from "@/lib/auth/gates";

export const Route = createFileRoute("/")({ component: Home });

const STEPS = [
  {
    icon: Box,
    title: "Conteneurs",
    text: "Chaque box a une capacité, un lieu et un statut. Tu vois ce qui est encore ouvert.",
  },
  {
    icon: Recycle,
    title: "Dépôts",
    text: "Un objet déposé compte dans le score : kilos évités et nombre de passages.",
  },
  {
    icon: Megaphone,
    title: "Annonces",
    text: "Publie ce que tu donnes ou ce que tu cherches : bois, textile, verre, métal.",
  },
  {
    icon: Leaf,
    title: "Projets",
    text: "Passe une idée d'upcycling en chantier, puis en pièce réalisée.",
  },
];

function Home() {
  return (
    <main className="mx-auto max-w-5xl px-5 py-8">
      <header className="flex items-center justify-between gap-4">
        <div className="flex items-center gap-2">
          <span className="grid h-10 w-10 place-items-center rounded-full bg-primary text-primary-ink">
            <Recycle className="h-5 w-5" />
          </span>
          <span className="text-lg font-semibold">UpcycleConnect</span>
        </div>
        <nav className="flex items-center gap-3 text-sm">
          <SignedOut>
            <Link to="/login" className="rounded-full bg-primary px-4 py-2 font-medium text-primary-ink">
              Entrer
            </Link>
          </SignedOut>
          <SignedIn>
            <Link to="/app" className="rounded-full bg-primary px-4 py-2 font-medium text-primary-ink">
              Mon espace
            </Link>
          </SignedIn>
        </nav>
      </header>

      <section className="mt-16 grid gap-10 md:grid-cols-[1.2fr_0.8fr] md:items-end">
        <div>
          <p className="text-sm font-medium uppercase tracking-widest text-clay">Mission 1</p>
          <h1 className="mt-3 max-w-xl text-5xl leading-tight text-ink">
            Ce qui dort encore peut devenir une pièce.
          </h1>
          <p className="mt-5 max-w-lg text-lg leading-relaxed text-muted">
            Plateforme de dépôt, de mise en relation et de projets d'upcycling.
            Particuliers, pros et salariés partagent les mêmes box, les mêmes annonces, le même score.
          </p>
          <div className="mt-8 flex flex-wrap gap-3">
            <Link to="/login" className="rounded-full bg-ink px-5 py-3 text-sm font-medium text-primary-ink">
              Créer un compte
            </Link>
            <a href="#parcours" className="rounded-full border border-border bg-surface px-5 py-3 text-sm font-medium">
              Voir le parcours
            </a>
          </div>
        </div>
        <aside className="rounded-card border border-border bg-surface p-6 shadow-sm">
          <p className="text-sm text-muted">Score d'exemple</p>
          <p className="display mt-1 text-6xl text-primary">186</p>
          <ul className="mt-6 space-y-3 text-sm">
            <li className="flex justify-between border-b border-border pb-2">
              <span>3 dépôts</span>
              <span className="text-muted">+ 24 pts</span>
            </li>
            <li className="flex justify-between border-b border-border pb-2">
              <span>12 kg détournés</span>
              <span className="text-muted">+ 24 pts</span>
            </li>
            <li className="flex justify-between">
              <span>2 projets réalisés</span>
              <span className="text-muted">+ 50 pts</span>
            </li>
          </ul>
        </aside>
      </section>

      <section id="parcours" className="mt-20 grid gap-4 sm:grid-cols-2">
        {STEPS.map((step) => (
          <article key={step.title} className="rounded-card border border-border bg-surface p-5">
            <step.icon className="h-5 w-5 text-primary" />
            <h2 className="mt-4 text-2xl">{step.title}</h2>
            <p className="mt-2 leading-relaxed text-muted">{step.text}</p>
          </article>
        ))}
      </section>

      <section className="mt-16 flex items-start gap-4 rounded-card bg-primary p-6 text-primary-ink">
        <CalendarDays className="mt-1 h-5 w-5 shrink-0" />
        <div>
          <h2 className="text-2xl">Planning des collectes</h2>
          <p className="mt-2 max-w-xl leading-relaxed opacity-90">
            Pose une date, une heure, un passage. Rien n'est partagé avec les autres comptes :
            chaque espace reste le tien.
          </p>
        </div>
      </section>
    </main>
  );
}
