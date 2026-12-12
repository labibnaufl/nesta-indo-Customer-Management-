import { useEffect } from 'react';
import { Link } from 'react-router-dom';
import { X } from 'lucide-react';
import { cn } from '../lib/utils';

/* ===== Button — pola shadcn (rounded-md, h-9/h-8), primer biru ===== */
const buttonVariants = {
  primary: 'bg-blue-600 text-white hover:bg-blue-700',
  destructive: 'bg-red-600 text-white hover:bg-red-700',
  outline: 'border border-zinc-300 bg-white hover:bg-zinc-100 hover:text-zinc-900',
  secondary: 'bg-zinc-100 text-zinc-900 hover:bg-zinc-200',
  ghost: 'hover:bg-zinc-100 hover:text-zinc-900',
};

const buttonSizes = {
  default: 'h-9 px-4 py-2 has-[>svg]:px-3',
  sm: 'h-8 gap-1.5 rounded-md px-3 text-xs has-[>svg]:px-2.5',
  xs: 'h-6 gap-1 rounded-md px-2 text-xs has-[>svg]:px-1.5',
  icon: 'size-9',
};

export function Button({ variant = 'primary', size = 'default', to, className, ...props }) {
  const classes = cn(
    'inline-flex shrink-0 items-center justify-center gap-2 rounded-md text-sm font-medium whitespace-nowrap transition-all outline-none disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg:not([class*="size-"])]:size-4',
    buttonVariants[variant],
    buttonSizes[size],
    className
  );
  if (to) {
    const { type, ...rest } = props;
    return <Link to={to} className={classes} {...rest} />;
  }
  return <button type="button" className={classes} {...props} />;
}

/* ===== Card ===== */
export function Card({ className, children }) {
  return (
    <div className={cn('flex flex-col gap-6 rounded-xl border border-zinc-200 bg-white py-6 shadow-sm', className)}>
      {children}
    </div>
  );
}

export function CardHeader({ className, children }) {
  return <div className={cn('grid auto-rows-min items-start gap-2 px-6', className)}>{children}</div>;
}

export function CardTitle({ className, children }) {
  return <div className={cn('leading-none font-semibold', className)}>{children}</div>;
}

export function CardDescription({ className, children }) {
  return <div className={cn('text-sm text-zinc-500', className)}>{children}</div>;
}

export function CardContent({ className, children }) {
  return <div className={cn('px-6', className)}>{children}</div>;
}

export function CardFooter({ className, children }) {
  return <div className={cn('flex items-center px-6', className)}>{children}</div>;
}

/* ===== StatCard — pola kartu statistik Simpul Negeri ===== */
export function StatCard({ label, value, suffix, icon: Icon, href }) {
  return (
    <Card className="h-full gap-6 overflow-hidden py-6 shadow-none">
      <div className="flex flex-row items-center justify-between px-6">
        <div className="text-sm font-medium text-zinc-500">{label}</div>
        {Icon && <Icon className="size-5 shrink-0 text-zinc-500" />}
      </div>
      <CardContent className="flex flex-1 flex-col justify-between gap-4 px-6">
        <p className="text-3xl font-bold tracking-tight">
          {value} {suffix && <span className="text-base font-normal text-zinc-500">{suffix}</span>}
        </p>
        {href && (
          <Link to={href} className="w-fit text-xs font-medium text-blue-600 hover:underline">
            Lihat detail →
          </Link>
        )}
      </CardContent>
    </Card>
  );
}

/* ===== Table ===== */
export function Table({ className, children }) {
  return (
    <div className="relative w-full min-w-0 overflow-x-auto">
      <table className={cn('w-full caption-bottom text-sm', className)}>{children}</table>
    </div>
  );
}

export function THead({ className, children }) {
  return <thead className={cn('[&_tr]:border-b [&_tr]:border-zinc-200', className)}>{children}</thead>;
}

export function TBody({ className, children }) {
  return <tbody className={cn('[&_tr:last-child]:border-0', className)}>{children}</tbody>;
}

export function TR({ className, children, ...props }) {
  return (
    <tr className={cn('border-b border-zinc-200 transition-colors hover:bg-zinc-100/50', className)} {...props}>
      {children}
    </tr>
  );
}

export function TH({ className, children }) {
  return <th className={cn('h-10 px-2 text-left align-middle font-medium whitespace-nowrap', className)}>{children}</th>;
}

export function TD({ className, children, ...props }) {
  return <td className={cn('p-2 align-middle whitespace-nowrap', className)} {...props}>{children}</td>;
}

/* ===== Form ===== */
const inputClasses =
  'h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none placeholder:text-zinc-400 disabled:pointer-events-none disabled:opacity-50 md:text-sm';

export function Input({ invalid, className, ...props }) {
  return (
    <input
      className={cn(
        inputClasses,
        invalid ? 'border-red-500' : 'border-zinc-300 focus-visible:border-blue-500',
        className
      )}
      aria-invalid={invalid || undefined}
      {...props}
    />
  );
}

export function Textarea({ invalid, className, ...props }) {
  return (
    <textarea
      className={cn(
        'min-h-20 w-full rounded-md border bg-transparent px-3 py-2 text-sm shadow-xs outline-none placeholder:text-zinc-400',
        invalid ? 'border-red-500' : 'border-zinc-300 focus-visible:border-blue-500',
        className
      )}
      aria-invalid={invalid || undefined}
      {...props}
    />
  );
}

export function Select({ className, children, ...props }) {
  return (
    <select
      className={cn(
        'h-9 rounded-md border border-zinc-300 bg-white px-3 text-sm shadow-xs outline-none focus-visible:border-blue-500',
        className
      )}
      {...props}
    >
      {children}
    </select>
  );
}

export function Field({ label, required, error, children }) {
  return (
    <div>
      <label className="mb-1.5 block text-sm font-medium">
        {label} {required && '*'}
      </label>
      {children}
      {error && <p className="mt-1 text-xs text-red-600">{error}</p>}
    </div>
  );
}

/* ===== Dialog hapus — pola Dialog Simpul Negeri ===== */
export function Modal({ open, onClose, title, description, children, footer }) {
  useEffect(() => {
    if (!open) return;
    const handler = (e) => {
      if (e.key === 'Escape') onClose();
    };
    window.addEventListener('keydown', handler);
    return () => window.removeEventListener('keydown', handler);
  }, [open, onClose]);

  if (!open) return null;
  return (
    <>
      <div className="fixed inset-0 z-50 bg-black/50" onClick={onClose} />
      <div className="fixed top-[50%] left-[50%] z-50 grid w-full max-w-[calc(100%-2rem)] translate-x-[-50%] translate-y-[-50%] gap-4 rounded-lg border border-zinc-200 bg-white p-6 shadow-lg outline-none sm:max-w-lg">
        <div className="flex flex-col gap-2">
          {title && <h3 className="text-lg font-semibold">{title}</h3>}
          {(description || children) && (
            <div className="text-sm text-zinc-500">{description ?? children}</div>
          )}
        </div>
        {footer && <div className="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">{footer}</div>}
        <button
          onClick={onClose}
          aria-label="Tutup"
          className="absolute top-4 right-4 rounded-md p-1 text-zinc-500 hover:bg-zinc-100"
        >
          <X className="size-4" />
        </button>
      </div>
    </>
  );
}

/* ===== Lainnya ===== */
export function PageHeader({ title, subtitle, action }) {
  return (
    <div className="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h1 className="text-3xl font-bold tracking-tight">{title}</h1>
        {subtitle && <p className="text-zinc-500">{subtitle}</p>}
      </div>
      {action}
    </div>
  );
}

export function Breadcrumb({ items }) {
  return (
    <nav className="flex min-w-0 items-center gap-1.5 text-sm">
      {items.map((item, i) => (
        <span key={i} className="flex min-w-0 items-center gap-1.5">
          {i > 0 && <span className="shrink-0 text-zinc-300">/</span>}
          {item.href ? (
            <Link to={item.href} className="truncate text-zinc-500 hover:text-zinc-900">
              {item.label}
            </Link>
          ) : (
            <span className="truncate font-medium text-zinc-900">{item.label}</span>
          )}
        </span>
      ))}
    </nav>
  );
}

export function Alert({ variant = 'success', children }) {
  return (
    <div
      className={cn(
        'rounded-lg border px-4 py-3 text-sm',
        variant === 'success'
          ? 'border-green-200 bg-green-50 text-green-800'
          : 'border-red-200 bg-red-50 text-red-700'
      )}
    >
      {children}
    </div>
  );
}

export function Skeleton({ className }) {
  return <div className={cn('animate-pulse rounded-lg bg-zinc-200', className)} />;
}
