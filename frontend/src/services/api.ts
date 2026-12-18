import { API_URL } from "../constants/application";

type ApiError = { message?: string };

export async function apiRequest<T>(
  path: string,
  options?: RequestInit,
): Promise<T> {
  const response = await fetch(`${API_URL}${path}`, {
    headers: { Accept: "application/json", "Content-Type": "application/json" },
    ...options,
  });
  const body = (await response.json()) as { data: T } & ApiError;
  if (!response.ok) throw new Error(body.message ?? "Something went wrong.");
  return body.data;
}
