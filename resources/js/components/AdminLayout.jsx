import { useState } from 'react';
import { Link, Outlet, useLocation } from 'react-router-dom';
import { LayoutDashboard, PanelLeft, UserPlus, Users } from 'lucide-react';
import { Breadcrumb } from './ui';
import { cn } from '../lib/utils';

const NAV_GROUPS = [
  {
    label: 'Utama',
    items: [{ to: '/', label: 'Dashboard', icon: LayoutDashboard, match: ['dashboard'] }],
  },
  {
    label: 'Manajemen',
    items: [
      { to: '/customers', label: 'Customer', icon: Users, match: ['index', 'show', 'edit'] },
      { to: '/customers/create', label: 'Tambah Customer', icon: UserPlus, match: ['create'] },
    ],
  },
];

function activePage(pathname) {
  if (pathname === '/') return 'dashboard';
  if (pathname === '/customers/create') return 'create';
  if (/^\/customers\/[^/]+\/edit$/.test(pathname)) return 'edit';
  if (/^\/customers\/[^/]+$/.test(pathname)) return 'show';
  return 'index';
}

function buildCrumbs(pathname) {
  const base = [{ label: 'Dashboard', href: '/' }];
  if (pathname === '/') return [{ label: 'Dashboard' }];
  if (pathname === '/customers') return [...base, { label: 'Customer' }];
  if (pathname === '/customers/create') {
    return [...base, { label: 'Customer', href: '/customers' }, { label: 'Tambah' }];
  }
  if (/^\/customers\/[^/]+\/edit$/.test(pathname)) {
    return [...base, { label: 'Customer', href: '/customers' }, { label: 'Edit' }];
  }
  if (/^\/customers\/[^/]+$/.test(pathname)) {
    return [...base, { label: 'Customer', href: '/customers' }, { label: 'Detail' }];
  }
  return base;
}

function SidebarLink({ to, icon: Icon, active, collapsed, children }) {
  return (
    <Link
      to={to}
      className={cn(
        'flex items-center gap-3 rounded-lg text-sm font-medium transition-colors',
        collapsed ? 'mx-auto mb-2 size-11 justify-center px-0' : 'px-3 py-2',
        active ? 'bg-blue-600 text-white' : 'text-zinc-600 hover:bg-zinc-200'
      )}
    >
      <Icon className="size-5 shrink-0" />
      {!collapsed && <span className="truncate">{children}</span>}
    </Link>
  );
}

export default function AdminLayout() {
  const [collapsed, setCollapsed] = useState(false);
  const { pathname } = useLocation();
  const page = activePage(pathname);
  const crumbs = buildCrumbs(pathname);

  return (
    <div className="flex min-h-svh bg-zinc-100">
      {/* ===== Sidebar (variant inset, w-72) ===== */}
      <div className={cn('hidden shrink-0 transition-[width] duration-200 md:block', collapsed ? 'w-20' : 'w-72')} />
      <div
        className={cn(
          'fixed inset-y-0 left-0 z-10 hidden h-svh flex-col bg-zinc-100 p-2 transition-[width] duration-200 md:flex',
          collapsed ? 'w-20' : 'w-72'
        )}
      >
        <div className="flex h-full w-full flex-col">
          {/* Brand */}
          <div className="flex items-center gap-2 px-2 py-2">
            <div className="flex size-10 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-blue-600 text-lg font-bold text-white">
              C
            </div>
            {!collapsed && (
              <div className="grid min-w-0 flex-1 text-left text-sm leading-tight">
                <span className="truncate font-semibold text-zinc-900">Customer Management</span>
                <span className="truncate text-xs text-zinc-500">Admin Panel</span>
              </div>
            )}
          </div>

            {/* Nav */}
            <nav className="flex-1 space-y-6 overflow-y-auto px-1 py-4">
              {NAV_GROUPS.map((group) => (
                <div key={group.label}>
                  {!collapsed && (
                    <p className="mb-1 px-3 text-[11px] font-medium uppercase tracking-wider text-zinc-500">
                      {group.label}
                    </p>
                  )}
                  <div className="space-y-0.5">
                    {group.items.map((item) => (
                      <SidebarLink
                        key={item.label}
                        to={item.to}
                        icon={item.icon}
                        collapsed={collapsed}
                        active={item.match.includes(page)}
                      >
                        {item.label}
                      </SidebarLink>
                    ))}
                  </div>
                </div>
              ))}
            </nav>

            {/* User */}
            <div className="border-t border-zinc-200 p-2">
              <div className="flex items-center gap-2 px-1 py-1.5">
                <div className="flex size-8 shrink-0 items-center justify-center rounded-lg bg-blue-600 text-xs font-semibold text-white">
                  AD
                </div>
                {!collapsed && (
                  <div className="grid min-w-0 flex-1 text-left text-sm leading-tight">
                    <span className="truncate font-medium text-zinc-900">Administrator</span>
                    <span className="truncate text-xs text-zinc-500">admin@localhost</span>
                  </div>
                )}
              </div>
            </div>
          </div>
        </div>

      {/* ===== Inset content ===== */}
      <main className={cn('relative flex w-full min-w-0 flex-1 flex-col rounded-xl bg-white shadow-sm', collapsed ? 'm-2' : 'm-2 ml-0')}>
        <header className="flex h-12 shrink-0 items-center gap-2 border-b border-zinc-200 px-4">
          <button
            onClick={() => setCollapsed((v) => !v)}
            className="inline-flex size-7 shrink-0 items-center justify-center gap-2 rounded-md text-sm font-medium transition-all outline-none hover:bg-zinc-100"
            title="Toggle Sidebar"
          >
            <PanelLeft className="size-4" />
          </button>
          <div className="mr-2 h-4 w-px bg-zinc-200" />
          <Breadcrumb items={crumbs} />
        </header>

        <div className="flex flex-1 flex-col">
          <div className="flex flex-1 flex-col gap-2">
            <div className="flex flex-col gap-4 px-2 py-4 md:gap-6 md:py-6 lg:px-4">
              <Outlet />
            </div>
          </div>
        </div>
      </main>
    </div>
  );
}
