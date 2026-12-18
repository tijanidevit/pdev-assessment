import type {
  Application,
  Role,
  ApplicationStatus,
} from "../types/application";

type Props = {
  application: Application;
  roles: Role[];
  saving: boolean;
  onDecision: (status: Exclude<ApplicationStatus, "new">) => void;
};

export function ApplicationRow({
  application,
  roles,
  saving,
  onDecision,
}: Props) {
  const initials = application.applicant_name
    .split(" ")
    .map((part) => part[0])
    .join("")
    .slice(0, 2);
  return (
    <article className="application-row">
      <div className="avatar">{initials}</div>
      <div className="candidate">
        <strong>{application.applicant_name}</strong>
        <span>
          {roles.find((role) => role.id === application.role_id)?.title}
        </span>
      </div>
      <span className={`status status-${application.status.toLowerCase()}`}>
        {application.status}
      </span>
      {application.status === "new" && (
        <div className="actions">
          <button disabled={saving} onClick={() => onDecision("shortlisted")}>
            Shortlist
          </button>
          <button
            className="secondary"
            disabled={saving}
            onClick={() => onDecision("declined")}
          >
            Decline
          </button>
        </div>
      )}
    </article>
  );
}
