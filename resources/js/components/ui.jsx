import { useEffect } from 'react';
import { Link } from 'react-router-dom';
import { X } from 'lucide-react';
import { cn } from '../lib/utils';

const buttonVariants = {
  primary: 'bg-blue-600 text-white hover:bg-blue-700',
  secondary: 'border border-zinc-300 bg-white text-zinc-700 hover:bg-zinc-100',
  danger: 'bg-red-600 text-white hover:bg-red-700',
  ghost: 'text-zinc-700 hover:bg-zinc-100',
};

const buttonSizes = {
  sm: 'px-2.5 py-1.5 text-xs',
  md: 'px-4 py-2 text-sm',
};

export function Button({ variant = 'primary', size = 'md', to, href, className, ...props }) {
  const classes = cn(
    'inline-flex items-center justify-center gap-2 rounded-lg font-medium transition-colors focus:outline-none disabled:pointer-events-none disabled:opacity-50',
    buttonSizes[size],
    buttonVariants[variant],
    className
  );
  if (to) return <Link to={to} className={classes} {...props} />;
  if (href) return <a href={href} className={classes} {...props} />;
  return <button type="button" className={classes} {...props} />;
}

export function Card({ className, children }) {
  return (
    <div className={cn('rounded-xl border border-zinc-200 bg-white shadow-none', className)}>
      {children}
    </div>
  );
}

export function CardHeader({ className, children }) {
  return <div className={cn('border-b border-zinc-200 p-4', className)}>{children}</div>;
}

export function CardContent({ className, children }) {
  return <div className={cn('p-6', className)}>{children}</div>;
}

export function CardFooter({ className, children }) {
  return <div className={cn('border-t border-zinc-200 p-4', className)}>{children}</div>;
}

export function PageHeader({ title, subtitle }) {
  return (
    <div className="flex flex-col gap-2">
      <h1 className="text-3xl font-bold tracking-tight">{title}</h1>
      {subtitle && <p className="text-zinc-500">{subtitle}</p>}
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

const inputClasses =
  'w-full rounded-lg border bg-white px-3 py-2 text-sm outline-none transition placeholder:text-zinc-400 focus:ring-1';

export function Input({ invalid, className, ...props }) {
  return (
    <input
      className={cn(
        inputClasses,
        invalid
          ? 'border-red-500 focus:border-red-500 focus:ring-red-500'
          : 'border-zinc-300 focus:border-blue-500 focus:ring-blue-500',
        className
      )}
      {...props}
    />
  );
}

export function Textarea({ invalid, className, ...props }) {
  return (
    <textarea
      className={cn(
        inputClasses,
        invalid
          ? 'border-red-500 focus:border-red-500 focus:ring-red-500'
          : 'border-zinc-300 focus:border-blue-500 focus:ring-blue-500',
        className
      )}
      {...props}
    />
  );
}

export function Modal({ open, onClose, title, children, footer }) {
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
    <div className="fixed inset-0 z-50 flex items-center justify-center p-4">
      <div className="absolute inset-0 bg-black/50" onClick={onClose} />
      <div className="relative w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
        <div className="flex items-start justify-between gap-4">
          {title && <h3 className="text-lg font-semibold">{title}</h3>}
          <button
            onClick={onClose}
            className="-mr-1 -mt-1 rounded-md p-1 text-zinc-500 hover:bg-zinc-100"
            aria-label="Tutup"
          >
            <X className="h-5 w-5" />
          </button>
        </div>
        <div className="mt-2 text-sm text-zinc-600">{children}</div>
        {footer && <div className="mt-6 flex justify-end gap-2">{footer}</div>}
      </div>
    </div>
  );
}
