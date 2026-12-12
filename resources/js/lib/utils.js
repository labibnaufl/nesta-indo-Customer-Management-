import { twMerge } from 'tailwind-merge';

/** Gabung class dengan override yang bersih (ala clsx + tailwind-merge). */
export function cn(...parts) {
  return twMerge(parts.filter(Boolean).join(' '));
}
