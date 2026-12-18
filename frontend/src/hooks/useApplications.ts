import { useEffect, useState } from "react";
import { apiRequest } from "../services/api";
import type {
  Application,
  ApplicationStatus,
  StatusFilter,
} from "../types/application";

export function useApplications(roleId: number | null, status: StatusFilter) {
  const [applications, setApplications] = useState<Application[]>([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");

  useEffect(() => {
    if (!roleId) return;
    const query = status === "all" ? "" : `?status=${status}`;
    apiRequest<{ applications: Application[] }>(
      `/roles/${roleId}/applications${query}`,
    )
      .then((data) => setApplications(data.applications))
      .catch((err: Error) => setError(err.message))
      .finally(() => setLoading(false));
  }, [roleId, status]);

  async function updateStatus(
    applicationId: number,
    nextStatus: Exclude<ApplicationStatus, "new">,
  ) {
    const updated = await apiRequest<Application>(
      `/applications/${applicationId}/status`,
      {
        method: "PATCH",
        body: JSON.stringify({ status: nextStatus }),
      },
    );
    setApplications((current) =>
      current.map((item) => (item.id === updated.id ? updated : item)),
    );
  }

  return { applications, loading, error, updateStatus };
}
