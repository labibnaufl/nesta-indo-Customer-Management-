import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom';
import AdminLayout from './components/AdminLayout';
import Dashboard from './pages/Dashboard';
import CustomersIndex from './pages/CustomersIndex';
import CustomerForm from './pages/CustomerForm';
import CustomerShow from './pages/CustomerShow';

export default function App() {
  return (
    <BrowserRouter>
      <Routes>
        <Route element={<AdminLayout />}>
          <Route path="/" element={<Dashboard />} />
          <Route path="/customers" element={<CustomersIndex />} />
          <Route path="/customers/create" element={<CustomerForm mode="create" />} />
          <Route path="/customers/:id" element={<CustomerShow />} />
          <Route path="/customers/:id/edit" element={<CustomerForm mode="edit" />} />
        </Route>

        <Route path="*" element={<Navigate to="/" replace />} />
      </Routes>
    </BrowserRouter>
  );
}
