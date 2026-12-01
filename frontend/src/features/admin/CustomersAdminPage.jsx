import { useState } from "react";
import { Link } from "react-router-dom";
import Alert from "../../components/Alert";
import Button from "../../components/Button";
import { adminApi } from "../../services/adminApi";
import { formatPrice, prettyDate } from "../../utils/format";
import { Empty, Field, Loading, Modal, Panel, Pill } from "./ui";
import { PAY_TEXT, PAY_TONE, STATUS_TONE, UNIT_LABEL, inputClass, useLoad } from "./helpers";

function Profile({ id, onChanged, onClose }) {
  const { data, loading, error, reload } = useLoad(() => adminApi.customer(id), [id]);
  const [form, setForm] = useState(null);
  const [msg, setMsg] = useState({ type: "", text: "" });
  const [busy, setBusy] = useState(false);
  if (loading) return <Loading />;
  if (error) return <Alert type="error">{error}</Alert>;
  const { customer: c, bookings } = data;
  const values = form ?? { name: c.name, phone: c.phone };
  const save = async (patch, text) => {
    setBusy(true);
    try {
      await adminApi.updateCustomer(c.id, patch);
      setMsg({ type: "success", text });
      setForm(null);
      reload();
      onChanged();
    } catch (e) {
      setMsg({ type: "error", text: e.message });
    } finally {
      setBusy(false);
    }
  };
  return (
    <div className="space-y-5 text-sm">
      {msg.text && <Alert type={msg.type}>{msg.text}</Alert>}
      <div className="flex items-center gap-2"><Pill tone={c.active ? "green" : "red"}>{c.active ? "Active" : "Deactivated"}</Pill><span className="text-gray-500">Joined {prettyDate(c.createdAt.slice(0, 10))} · {c.email}</span></div>
      <div className="grid gap-3 sm:grid-cols-2">
        <Field label="Name"><input value={values.name} onChange={(e) => setForm({ ...values, name: e.target.value })} className={inputClass} /></Field>
        <Field label="Phone"><input value={values.phone} onChange={(e) => setForm({ ...values, phone: e.target.value })} className={inputClass} /></Field>
      </div>
      <div className="flex flex-wrap gap-3">
        <Button fullWidth={false} loading={busy} disabled={form === null} onClick={() => save(values, "Profile saved.")}>Save profile</Button>
        <Button variant="outline" fullWidth={false} loading={busy} onClick={() => save({ active: !c.active }, c.active ? "Account deactivated. They can no longer log in." : "Account re-activated.")}>{c.active ? "Deactivate account" : "Re-activate account"}</Button>
        <Button variant="outline" fullWidth={false} onClick={onClose}>Close</Button>
      </div>
      <div>
        <h3 className="font-semibold">Booking history ({bookings.length})</h3>
        {bookings.length === 0 ? <p className="mt-1 text-gray-500">No bookings yet.</p> : (
          <ul className="mt-2 divide-y divide-gray-100">
            {bookings.map((b) => (
              <li key={b.reference} className="flex flex-wrap items-center justify-between gap-2 py-2.5">
                <span><Link to={`/admin/bookings?open=${b.reference}`} className="font-semibold text-brand hover:underline">{b.reference}</Link> · {b.title} <span className="text-gray-500">({UNIT_LABEL[b.unit]}, {prettyDate(b.startDate)})</span></span>
                <span className="flex gap-2"><Pill tone={STATUS_TONE[b.status]}>{b.status}</Pill><Pill tone={PAY_TONE[b.paymentStatus]}>{PAY_TEXT[b.paymentStatus]}</Pill></span>
              </li>
            ))}
          </ul>
        )}
      </div>
    </div>
  );
}

export default function CustomersAdminPage() {
  const [q, setQ] = useState("");
  const [open, setOpen] = useState(null);
  const { data, loading, error, reload } = useLoad(() => adminApi.customers({ q }), [q]);
  const customers = data?.customers ?? [];
  return (
    <div className="space-y-6">
      <h1 className="font-heading text-2xl font-bold text-ink">Customers</h1>
      <Panel>
        <Field label="Search customers"><input type="search" value={q} onChange={(e) => setQ(e.target.value)} placeholder="Name, email or phone…" className={`${inputClass} max-w-md`} /></Field>
      </Panel>
      {error && <Alert type="error">{error}</Alert>}
      <Panel title={`${customers.length} customers`}>
        {loading ? <Loading /> : customers.length === 0 ? <Empty>No customers found.</Empty> : (
          <div className="overflow-x-auto">
            <table className="w-full min-w-[40rem] text-left text-sm">
              <thead><tr className="border-b border-gray-200 text-xs uppercase tracking-wider text-gray-500">{["Name", "Email", "Phone", "Joined", "Bookings", "Paid", "Status"].map((h) => <th key={h} scope="col" className="px-3 py-2 font-semibold">{h}</th>)}</tr></thead>
              <tbody>
                {customers.map((c) => (
                  <tr key={c.id} className="border-b border-gray-100 hover:bg-sand/60">
                    <td className="px-3 py-2.5"><button type="button" onClick={() => setOpen(c.id)} className="font-semibold text-brand hover:underline">{c.name}</button></td>
                    <td className="px-3 py-2.5">{c.email}</td>
                    <td className="px-3 py-2.5">{c.phone}</td>
                    <td className="px-3 py-2.5 whitespace-nowrap">{prettyDate(c.createdAt.slice(0, 10))}</td>
                    <td className="px-3 py-2.5">{c.bookingCount}</td>
                    <td className="px-3 py-2.5">{formatPrice(c.totalSpent)}</td>
                    <td className="px-3 py-2.5"><Pill tone={c.active ? "green" : "red"}>{c.active ? "Active" : "Off"}</Pill></td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </Panel>
      <Modal open={open !== null} onClose={() => setOpen(null)} title="Customer profile" wide>
        {open !== null && <Profile id={open} onChanged={reload} onClose={() => setOpen(null)} />}
      </Modal>
    </div>
  );
}
