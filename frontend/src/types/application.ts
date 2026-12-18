export type ApplicationStatus = "new" | "shortlisted" | "declined";
export type StatusFilter = "all" | ApplicationStatus;

export type Role = {
  id: number;
  title: string;
};

export type Application = {
  id: number;
  applicant_name: string;
  status: ApplicationStatus;
  role_id: number;
};
