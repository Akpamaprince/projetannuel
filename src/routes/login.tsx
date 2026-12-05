import { createFileRoute, useNavigate } from "@tanstack/react-router";
import { useState } from "react";
import { Recycle } from "lucide-react";
import { GROK_PROVIDERS, authClient, signIn } from "@/lib/auth/client";
import { saveProfile } from "@/lib/upcycle.functions";

export const Route = createFileRoute("/login")({ component: Login });

const ROLES = [
  { id: "particulier", label: "Particulier" },
  { id: "professionnel", label: "Professionnel" },
  { id: "salarie", label: "Salarié" },
  { id: "admin", label: "Admin" },
];

function Login() {
  const navigate = useNavigate();
  const [mode, setMode] = useState<"in" | "up">("up");
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [firstName, setFirstName] = useState("");
  const [lastName, setLastName] = useState("");
  const [role, setRole] = useState("particulier");
  const [error, setError] = useState("");
  const [busy, setBusy] = useState(false);

  async function submit(event: React.FormEvent) {
    event.preventDefault();
    setError("");
    setBusy(true);
    try {
      if (mode === "up") {
        const result = await authClient.signUp.email({
          email,
          password,
          name: `${firstName} ${lastName}`.trim() || email,
        });
        if (result.error) {
          setError(result.error.message ?? "Inscription impossible");
          return;
        }
        await saveProfile({ data: { firstName, lastName, role } });
      } else {
        const result = await authClient.signIn.email({ email, password });
        if (result.error) {
          setError(result.error.message ?? "Connexion impossible");
          return;
        }
      }
      await navigate({ to: "/app" });
    } catch (err) {
      setError(err instanceof Error ? err.message : "Erreur");
    } finally {
      setBusy(false);
    }
  }

  return (
    <main className="mx-auto grid min-h-screen max-w-5xl items-center gap-10 px-5 py-10 md:grid-cols-2">
      <div>
        <a href="/" className="inline-flex items-center gap-2 text-sm text-muted">
          <span className="grid h-9 w-9 place-items-center rounded-full bg-primary text-primary-ink">
            <Recycle className="h-4 w-4" />
          </span>
          UpcycleConnect
        </a>
        <h1 className="mt-8 text-4xl leading-tight">
          {mode === "up" ? "Ouvre ton espace." : "Content de te revoir."}
        </h1>
        <p className="mt-3 max-w-sm leading-relaxed text-muted">
          Le rôle sert à distinguer particulier, pro, salarié et admin. Tes box et tes projets restent liés à ton compte.
        </p>
      </div>

      <form onSubmit={submit} className="rounded-card border border-border bg-surface p-6 shadow-sm">
        <div className="grid grid-cols-2 gap-2 rounded-full bg-bg p-1 text-sm">
          <button
            type="button"
            onClick={() => setMode("up")}
            className={`rounded-full py-2 ${mode === "up" ? "bg-ink text-primary-ink" : "text-muted"}`}
          >
            Inscription
          </button>
          <button
            type="button"
            onClick={() => setMode("in")}
            className={`rounded-full py-2 ${mode === "in" ? "bg-ink text-primary-ink" : "text-muted"}`}
          >
            Connexion
          </button>
        </div>

        {mode === "up" && (
          <div className="mt-5 grid gap-3 sm:grid-cols-2">
            <Field label="Prénom" value={firstName} onChange={setFirstName} />
            <Field label="Nom" value={lastName} onChange={setLastName} />
            <label className="sm:col-span-2 text-sm">
              <span className="mb-1 block text-muted">Rôle</span>
              <select
                value={role}
                onChange={(event) => setRole(event.target.value)}
                className="w-full rounded-xl border border-border bg-bg px-3 py-3"
              >
                {ROLES.map((item) => (
                  <option key={item.id} value={item.id}>
                    {item.label}
                  </option>
                ))}
              </select>
            </label>
          </div>
        )}

        <div className="mt-4 grid gap-3">
          <Field label="Email" type="email" value={email} onChange={setEmail} required />
          <Field label="Mot de passe" type="password" value={password} onChange={setPassword} required />
        </div>

        {error && <p className="mt-3 text-sm text-clay">{error}</p>}

        <button
          type="submit"
          disabled={busy}
          className="mt-5 w-full rounded-full bg-primary py-3 font-medium text-primary-ink disabled:opacity-60"
        >
          {busy ? "Un instant…" : mode === "up" ? "Créer le compte" : "Se connecter"}
        </button>

        <div className="mt-5 grid gap-2">
          {GROK_PROVIDERS.map((provider) => (
            <button
              key={provider.providerId}
              type="button"
              onClick={() => signIn(provider.providerId, { callbackURL: "/app" })}
              className="w-full rounded-full border border-border py-3 text-sm"
            >
              Continuer avec {provider.label}
            </button>
          ))}
        </div>
      </form>
    </main>
  );
}

function Field({
  label,
  value,
  onChange,
  type = "text",
  required,
}: {
  label: string;
  value: string;
  onChange: (value: string) => void;
  type?: string;
  required?: boolean;
}) {
  return (
    <label className="text-sm">
      <span className="mb-1 block text-muted">{label}</span>
      <input
        type={type}
        required={required}
        value={value}
        onChange={(event) => onChange(event.target.value)}
        className="w-full rounded-xl border border-border bg-bg px-3 py-3"
      />
    </label>
  );
}
