import type { StatusFilter } from "../types/application";

export const STATUS_FILTERS: StatusFilter[] = [
  "all",
  "new",
  "shortlisted",
  "declined",
];
export const API_URL =
  import.meta.env.VITE_API_URL ?? "http://127.0.0.1:8000/api";
