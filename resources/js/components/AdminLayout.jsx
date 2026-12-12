import { useState } from 'react';
import { Link, Outlet, useLocation } from 'react-router-dom';
import { LayoutDashboard, Menu, UserPlus, Users } from 'lucide-react';
import { Breadcrumb } from './ui';
import { cn } from '../lib/utils';

const NAV_GROUPS = [
  {
    label: 'Utama',
    items: [{ to: '/customers', label: 'Dashboard', icon: LayoutDashboard, match: ['index'] }],
  },
  {
    label: 'Manajemen',
    items: [
      { to: '/customers', label: 'Customer', icon: Users, match: ['show', 'edit'] },
      { to: '/customers/create', label: 'Tambah Customer', icon: UserPlus, match: ['create'] },
    ],
  },
];

function activePage(pathname) {
  if (pathname === '/customers/create') return 'create';
  if (/^\/customers\/[^/]+\/edit$/.test(pathname)) return 'edit';
  if (/^\/customers\/[^/]+$/.test(pathname)) return 'show';
  return 'index';
}

function SidebarLink({ to, icon: Icon, active, collapsed, children }) {
  return (
    <Link
      to={to}
      className={cn(
        'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors',
        collapsed && 'justify-center',
        active ? 'bg-blue-100 text-blue-900' : 'text-zinc-600 hover:bg-zinc-100'
      )}
    >
      <Icon className="h-5 w-5 shrink-0" />
      {!collapsed && <span className="truncate">{children}</span>}
    </Link>
  );
}

function buildCrumbs(pathname) {
  const base = [{ label: 'Dashboard', href: '/customers' }];
  if (pathname === '/customers/create') {
    return [...base, { label: 'Customer', href: '/customers' }, { label: 'Tambah' }];
  }
  if (/^\/customers\/[^/]+\/edit$/.test(pathname)) {
    return [...base, { label: 'Customer', href: '/customers' }, { label: 'Edit' }];
  }
  if (/^\/customers\/[^/]+$/.test(pathname)) {
    return [...base, { label: 'Customer', href: '/customers' }, { label: 'Detail' }];
  }
  return [...base, { label: 'Customer' }];
}

export default function AdminLayout() {
  const [collapsed, setCollapsed] = useState(false);
  const { pathname } = useLocation();
  const page = activePage(pathname);
  const crumbs = buildCrumbs(pathname);

  return (
    <div className="flex min-h-screen">
      {/* ===== Sidebar ===== */}
      <aside
        className={cn(
          'sticky top-0 flex h-screen min-h-screen shrink-0 flex-col border-r border-zinc-200 bg-white transition-all',
          collapsed ? 'w-[4.5rem]' : 'w-64'
        )}
      >
        <div className="flex h-16 items-center gap-3 border-b border-zinc-200 px-4">
          <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-600 text-lg font-bold text-white">
            C
          </div>
          {!collapsed && (
            <div className="leading-tight">
              <p className="truncate text-sm font-semibold">Customer Management</p>
              <p className="truncate text-xs text-zinc-500">Admin Panel</p>
            </div>
          )}
        </div>

        <nav className="flex-1 space-y-6 overflow-y-auto px-3 py-4">
          {NAV_GROUPS.map((group) => (
            <div key={group.label}>
              {!collapsed && (
                <p className="mb-1 px-3 text-[11px] font-medium uppercase tracking-wider text-zinc-400">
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

        <div className="border-t border-zinc-200 p-3">
          <div className="flex items-center gap-3 rounded-lg px-2 py-2">
            <div className="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-600 text-xs font-semibold text-white">
              AD
            </div>
            {!collapsed && (
              <div className="min-w-0 leading-tight">
                <p className="truncate text-sm font-medium">Administrator</p>
                <p className="truncate text-xs text-zinc-500">admin@localhost</p>
              </div>
            )}
          </div>
        </div>
      </aside>

      {/* ===== Main ===== */}
      <div className="flex min-w-0 flex-1 flex-col">
        <header className="sticky top-0 z-10 flex h-12 shrink-0 items-center gap-2 border-b border-zinc-200 bg-white px-4">
          <button
            onClick={() => setCollapsed((v) => !v)}
            className="rounded-md p-1.5 text-zinc-600 hover:bg-zinc-100"
            title="Tutup/buka sidebar"
          >
            <Menu className="h-5 w-5" />
          </button>
          <div className="h-4 w-px bg-zinc-200" />
          <Breadcrumb items={crumbs} />
        </header>

        <main className="flex-1 p-6 lg:p-8">
          <div className="mx-auto max-w-6xl">
            <Outlet />
          </div>
        </main>
      </div>
    </div>
  );
}
