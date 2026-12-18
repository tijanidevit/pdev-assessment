import { useEffect, useState } from "react";
import { apiRequest } from "../services/api";
import type {
  Application,
  ApplicationStatus,
  StatusFilter,
} from "../types/application";

export function useApplications(roleId: number | null, status: StatusFilter) {
  const [applications, setApplications] = useState<Application[]>([]);
  const [loadedKey, setLoadedKey] = useState<string | null>(null);
  const [error, setError] = useState("");
  const requestKey = roleId ? `${roleId}:${status}` : null;
  const loading = requestKey !== null && loadedKey !== requestKey;

  useEffect(() => {
    if (!roleId) return;
    const query = status === "all" ? "" : `?status=${status}`;
    const currentKey = `${roleId}:${status}`;
    apiRequest<{ applications: Application[] }>(
      `/roles/${roleId}/applications${query}`,
    )
      .then((data) => {
        setApplications(data.applications);
        setLoadedKey(currentKey);
      })
      .catch((err: Error) => {
        setError(err.message);
        setLoadedKey(currentKey);
      });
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
