import { useState } from "react";
import "./App.css";
import { ApplicationQueue } from "./components/ApplicationQueue";
import { RoleFilters } from "./components/RoleFilters";
import { useApplications } from "./hooks/useApplications";
import { useRoles } from "./hooks/useRoles";
import type { Application, StatusFilter } from "./types/application";

function App() {
  const { roles, loading: rolesLoading, error: rolesError } = useRoles();
  const [selectedRoleId, setSelectedRoleId] = useState<number | null>(null);
  const [selectedStatus, setSelectedStatus] = useState<StatusFilter>("all");
  const [savingId, setSavingId] = useState<number | null>(null);
  const [decisionError, setDecisionError] = useState("");
  const {
    applications,
    loading,
    error: applicationsError,
    updateStatus,
  } = useApplications(selectedRoleId ?? roles[0]?.id ?? null, selectedStatus);
  const roleId = selectedRoleId ?? roles[0]?.id ?? null;
  const error = decisionError || rolesError || applicationsError;

  async function handleDecision(
    application: Application,
    status: "shortlisted" | "declined",
  ) {
    setSavingId(application.id);
    setDecisionError("");
    try {
      await updateStatus(application.id, status);
    } catch (err) {
      setDecisionError(
        err instanceof Error ? err.message : "Unable to save this decision.",
      );
    } finally {
      setSavingId(null);
    }
  }

  return (
    <main className="app-shell">
      <header className="page-header">
        <div>
          <p className="eyebrow">PRODEVS RECRUITING</p>
          <h1>Application review</h1>
          <p className="subtitle">
            Review applicants and record your hiring decisions.
          </p>
        </div>
        <div className="header-mark">PR</div>
      </header>
      {error && (
        <div className="alert" role="alert">
          {error}
        </div>
      )}
      {rolesLoading && (
        <div className="loading-banner" role="status" aria-live="polite">
          <span className="spinner" aria-hidden="true" />
          Loading available roles…
        </div>
      )}
      <RoleFilters
        roles={roles}
        roleId={roleId}
        status={selectedStatus}
        onRoleChange={setSelectedRoleId}
        onStatusChange={setSelectedStatus}
        loading={rolesLoading}
      />
      <ApplicationQueue
        applications={applications}
        roles={roles}
        roleId={roleId}
        loading={rolesLoading || loading}
        savingId={savingId}
        onDecision={handleDecision}
      />
    </main>
  );
}

export default App;
