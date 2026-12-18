import type { Application, Role } from "../types/application";
import { ApplicationRow } from "./ApplicationRow";

type Props = {
  applications: Application[];
  roles: Role[];
  roleId: number | null;
  loading: boolean;
  savingId: number | null;
  onDecision: (
    application: Application,
    status: "shortlisted" | "declined",
  ) => void;
};

export function ApplicationQueue({
  applications,
  roles,
  roleId,
  loading,
  savingId,
  onDecision,
}: Props) {
  const title =
    roles.find((role) => role.id === roleId)?.title ?? "Applications";
  return (
    <section className="queue-card">
      <div className="queue-heading">
        <div>
          <p className="eyebrow">CANDIDATE QUEUE</p>
          <h2>{title}</h2>
        </div>
        <span className="count">
          {applications.length} applicant{applications.length === 1 ? "" : "s"}
        </span>
      </div>
      {loading ? (
        <p className="empty-state">Loading applications…</p>
      ) : applications.length === 0 ? (
        <p className="empty-state">No applications match these filters.</p>
      ) : (
        <div className="application-list">
          {applications.map((application) => (
            <ApplicationRow
              key={application.id}
              application={application}
              roles={roles}
              saving={savingId === application.id}
              onDecision={(status) => onDecision(application, status)}
            />
          ))}
        </div>
      )}
    </section>
  );
}
