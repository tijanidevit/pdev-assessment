import type { Role, StatusFilter } from "../types/application";
import { STATUS_FILTERS } from "../constants/application";

type Props = {
  roles: Role[];
  roleId: number | null;
  status: StatusFilter;
  onRoleChange: (id: number) => void;
  onStatusChange: (status: StatusFilter) => void;
  loading: boolean;
};

export function RoleFilters({
  roles,
  roleId,
  status,
  onRoleChange,
  onStatusChange,
  loading,
}: Props) {
  return (
    <section className="toolbar" aria-label="Application filters">
      <label>
        <span>Open role</span>
        <select
          disabled={loading}
          value={roleId ?? ""}
          onChange={(event) => onRoleChange(Number(event.target.value))}
        >
          {roles.map((role) => (
            <option value={role.id} key={role.id}>
              {role.title}
            </option>
          ))}
        </select>
      </label>
      <label>
        <span>Application status</span>
        <select
          disabled={loading}
          value={status}
          onChange={(event) =>
            onStatusChange(event.target.value as StatusFilter)
          }
        >
          {STATUS_FILTERS.map((filter) => (
            <option value={filter} key={filter}>
              {filter}
            </option>
          ))}
        </select>
      </label>
    </section>
  );
}
