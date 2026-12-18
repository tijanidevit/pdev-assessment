import { useEffect, useState } from "react";
import { apiRequest } from "../services/api";
import type { Role } from "../types/application";

export function useRoles() {
  const [roles, setRoles] = useState<Role[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    apiRequest<Role[]>("/roles")
      .then(setRoles)
      .catch((err: Error) => setError(err.message))
      .finally(() => setLoading(false));
  }, []);

  return { roles, loading, error };
}
