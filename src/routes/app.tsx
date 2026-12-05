import { createFileRoute } from "@tanstack/react-router";
import { RedirectToSignIn, SignInGate } from "@/lib/auth/gates";
import { Workspace } from "@/components/workspace";

export const Route = createFileRoute("/app")({ component: AppPage });

function AppPage() {
  return (
    <SignInGate fallback={<RedirectToSignIn />}>
      <Workspace />
    </SignInGate>
  );
}
