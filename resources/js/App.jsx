import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom';
import AdminLayout from './components/AdminLayout';
import CustomersIndex from './pages/CustomersIndex';
import CustomerForm from './pages/CustomerForm';
import CustomerShow from './pages/CustomerShow';

export default function App() {
  return (
    <BrowserRouter>
      <Routes>
        <Route path="/" element={<Navigate to="/customers" replace />} />

        <Route element={<AdminLayout />}>
          <Route path="/customers" element={<CustomersIndex />} />
          <Route path="/customers/create" element={<CustomerForm mode="create" />} />
          <Route path="/customers/:id" element={<CustomerShow />} />
          <Route path="/customers/:id/edit" element={<CustomerForm mode="edit" />} />
        </Route>

        <Route path="*" element={<Navigate to="/customers" replace />} />
      </Routes>
    </BrowserRouter>
  );
}
