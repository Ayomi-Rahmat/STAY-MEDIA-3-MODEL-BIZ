import { addDays, todayString } from "../utils/format";
import { del, fail, get, IS_MOCK, post, put, wait } from "./api";
import { addNotification, addPayment, readBookings, sendMockEmail, updateBooking } from "./mockBookings";
import { nextId, readCollection, writeCollection } from "./mockDb";

/*
  EVERYTHING THE ADMIN DASHBOARD CAN DO.
  Test mode: works on the shared test database (services/mockDb.js).
  Real mode: calls the /api/admin/... routes listed in API_CONTRACT.md section 25. The server must check that the
  logged-in user has role "admin" on EVERY one of them - hiding the screens in the browser is not security.
*/

const A = "/api/admin";
const MANAGED = [
  "menuCategories", "menuItems", "rooms", "roomBlocks", "events", "clubTables", "clubFacilities", "clubRules",
  "hotelFacilities", "hotelRules", "restaurantFacilities", "restaurantServices", "openingHours", "gallery",
  "posts", "reviews", "faqs", "timeline", "team", "pages", "siteInfo",
];

const inRange = (iso, from, to) => (!from || iso.slice(0, 10) >= from) && (!to || iso.slice(0, 10) <= to);

function bookingFilter(rows, f = {}) {
  const q = (f.q ?? "").trim().toLowerCase();
  return rows.filter(
    (b) =>
      (!f.unit || f.unit === "all" || b.unit === f.unit) &&
      (!f.status || f.status === "all" || b.status === f.status) &&
      (!f.payment || f.payment === "all" || b.paymentStatus === f.payment) &&
      inRange(b.createdAt, f.from, f.to) &&
      (!q || [b.reference, b.title, b.customer.name, b.customer.email, b.customer.phone].some((x) => String(x ?? "").toLowerCase().includes(q))),
  );
}

const sum = (rows, pick) => rows.reduce((total, row) => total + (pick(row) || 0), 0);

const mockAdmin = {
  async overview() {
    await wait(400);
    const bookings = readBookings();
    const payments = readCollection("payments").filter((p) => p.status === "success");
    const customers = readCollection("customers");
    const today = todayString();
    const days = Array.from({ length: 14 }, (_, i) => addDays(today, i - 13));
    const month = today.slice(0, 7);
    return {
      totals: {
        bookings: bookings.length,
        pending: bookings.filter((b) => b.status === "pending").length,
        revenue: sum(payments, (p) => p.amount),
        revenueThisMonth: sum(payments.filter((p) => p.createdAt.startsWith(month)), (p) => p.amount),
        customers: customers.length,
        outstanding: sum(bookings.filter((b) => b.status !== "cancelled"), (b) => b.total - b.amountPaid),
        todayArrivals: bookings.filter((b) => b.startDate === today && b.status !== "cancelled").length,
      },
      byUnit: ["restaurant", "hotel", "club"].map((unit) => ({
        unit,
        bookings: bookings.filter((b) => b.unit === unit).length,
        revenue: sum(payments.filter((p) => p.unit === unit), (p) => p.amount),
      })),
      byStatus: ["pending", "confirmed", "completed", "cancelled"].map((status) => ({ status, count: bookings.filter((b) => b.status === status).length })),
      daily: days.map((date) => ({
        date,
        bookings: bookings.filter((b) => b.createdAt.startsWith(date)).length,
        revenue: sum(payments.filter((p) => p.createdAt.startsWith(date)), (p) => p.amount),
      })),
      recent: bookings.slice().sort((a, b) => b.createdAt.localeCompare(a.createdAt)).slice(0, 6),
    };
  },

  async bookings(filters) {
    await wait(300);
    return { bookings: bookingFilter(readBookings(), filters).sort((a, b) => b.createdAt.localeCompare(a.createdAt)) };
  },
  async booking(reference) {
    await wait(200);
    const booking = readBookings().find((b) => b.reference === reference);
    if (!booking) throw fail("Booking not found.", 404);
    return { booking, payments: readCollection("payments").filter((p) => p.bookingRef === reference) };
  },
  // patch can hold: status, paymentStatus, adminNote
  async updateBooking(reference, patch) {
    await wait(400);
    const before = readBookings().find((b) => b.reference === reference);
    if (!before) throw fail("Booking not found.", 404);
    const updated = updateBooking(reference, patch);
    if (patch.status && patch.status !== before.status) {
      if (patch.status === "confirmed") sendMockEmail("booking_confirmed", { booking: updated }, updated.customer.email);
      if (patch.status === "cancelled") sendMockEmail("booking_cancelled", { booking: updated }, updated.customer.email);
      addNotification({ userId: updated.userId, type: "booking", title: `Booking ${patch.status}`, text: `Your booking ${reference} is now ${patch.status}.`, link: `/account/bookings/${reference}` });
    }
    return { booking: updated };
  },
  // Cash / bank transfer taken at the desk.
  async recordPayment(reference, { amount, method }) {
    await wait(400);
    const booking = readBookings().find((b) => b.reference === reference);
    if (!booking) throw fail("Booking not found.", 404);
    const value = Number(amount);
    if (!(value > 0)) throw fail("Enter an amount above zero.", 422, { amount: "Enter an amount above zero." });
    if (value > booking.total - booking.amountPaid) throw fail("That is more than the balance.", 422, { amount: "More than the balance due." });
    const amountPaid = booking.amountPaid + value;
    const updated = updateBooking(reference, {
      amountPaid,
      paymentStatus: amountPaid >= booking.total ? "paid" : "deposit_paid",
      status: booking.status === "pending" ? "confirmed" : booking.status,
    });
    addPayment({ bookingRef: reference, unit: booking.unit, customerName: booking.customer.name, customerEmail: booking.customer.email, amount: value, status: "success", method });
    addNotification({ userId: booking.userId, type: "payment", title: "Payment received", text: `We recorded a payment of ₦${value.toLocaleString()} for ${reference}.`, link: `/account/bookings/${reference}` });
    return { booking: updated };
  },

  async payments(filters = {}) {
    await wait(300);
    const q = (filters.q ?? "").trim().toLowerCase();
    return {
      payments: readCollection("payments").filter(
        (p) =>
          (!filters.status || filters.status === "all" || p.status === filters.status) &&
          (!filters.unit || filters.unit === "all" || p.unit === filters.unit) &&
          inRange(p.createdAt, filters.from, filters.to) &&
          (!q || [p.reference, p.bookingRef, p.customerName, p.customerEmail].some((x) => String(x).toLowerCase().includes(q))),
      ),
    };
  },
  async markRefunded(reference) {
    await wait(400);
    const updated = updateBooking(reference, { paymentStatus: "refunded" });
    if (!updated) throw fail("Booking not found.", 404);
    return { booking: updated };
  },

  async customers(filters = {}) {
    await wait(300);
    const q = (filters.q ?? "").trim().toLowerCase();
    const bookings = readBookings();
    const customers = readCollection("customers")
      .filter((c) => !q || [c.name, c.email, c.phone].some((x) => String(x ?? "").toLowerCase().includes(q)))
      .map((c) => {
        const mine = bookings.filter((b) => b.userId === c.id);
        return { ...c, bookingCount: mine.length, totalSpent: sum(mine, (b) => b.amountPaid) };
      });
    return { customers };
  },
  async customer(id) {
    await wait(250);
    const customer = readCollection("customers").find((c) => c.id === Number(id));
    if (!customer) throw fail("Customer not found.", 404);
    return { customer, bookings: readBookings().filter((b) => b.userId === customer.id) };
  },
  async updateCustomer(id, patch) {
    await wait(300);
    writeCollection("customers", readCollection("customers").map((c) => (c.id === Number(id) ? { ...c, ...patch } : c)));
    return {};
  },

  // ---- editable content (menu, rooms, events, blog...) ----
  async list(name) {
    if (!MANAGED.includes(name)) throw fail("Unknown section.", 404);
    await wait(150);
    return { items: readCollection(name) };
  },
  async save(name, record) {
    if (!MANAGED.includes(name)) throw fail("Unknown section.", 404);
    await wait(350);
    const list = readCollection(name);
    if (record.id !== undefined && list.some((item) => item.id === record.id)) {
      writeCollection(name, list.map((item) => (item.id === record.id ? { ...item, ...record } : item)));
      return { item: record };
    }
    const item = { ...record, id: record.id ?? nextId(list) };
    writeCollection(name, [...list, item]);
    return { item };
  },
  async remove(name, id) {
    if (!MANAGED.includes(name)) throw fail("Unknown section.", 404);
    await wait(250);
    writeCollection(name, readCollection(name).filter((item) => item.id !== id));
    return {};
  },
  // Test mode shrinks the picture and keeps it inside the record. Real mode uploads the file and gets back a web address.
  async upload(file) {
    const dataUrl = await new Promise((resolve, reject) => {
      const reader = new FileReader();
      reader.onload = () => resolve(reader.result);
      reader.onerror = () => reject(fail("Could not read that file."));
      reader.readAsDataURL(file);
    });
    const image = await new Promise((resolve, reject) => {
      const img = new Image();
      img.onload = () => resolve(img);
      img.onerror = () => reject(fail("That file is not a picture we can use."));
      img.src = dataUrl;
    });
    const scale = Math.min(1, 900 / Math.max(image.width, image.height));
    const canvas = document.createElement("canvas");
    canvas.width = Math.round(image.width * scale);
    canvas.height = Math.round(image.height * scale);
    canvas.getContext("2d").drawImage(image, 0, 0, canvas.width, canvas.height);
    return { url: canvas.toDataURL("image/jpeg", 0.8) };
  },

  // ---- reports ----
  async report(type, { from, to } = {}) {
    await wait(400);
    const bookings = bookingFilter(readBookings(), { from, to });
    const payments = readCollection("payments").filter((p) => inRange(p.createdAt, from, to));
    const customers = readCollection("customers").filter((c) => inRange(c.createdAt, from, to));
    if (type === "bookings") {
      return {
        summary: [["Bookings", bookings.length], ["Confirmed", bookings.filter((b) => b.status === "confirmed").length], ["Cancelled", bookings.filter((b) => b.status === "cancelled").length], ["Guests", sum(bookings, (b) => b.guests)]],
        columns: ["Reference", "Business", "Booking", "Customer", "Date", "Guests", "Status", "Total"],
        rows: bookings.map((b) => [b.reference, b.unit, b.title, b.customer.name, b.startDate, b.guests, b.status, b.total]),
      };
    }
    if (type === "payments") {
      const ok = payments.filter((p) => p.status === "success");
      return {
        summary: [["Successful", ok.length], ["Failed", payments.length - ok.length], ["Money received", sum(ok, (p) => p.amount)]],
        columns: ["Payment ref", "Booking", "Customer", "Business", "Method", "Status", "Amount", "Date"],
        rows: payments.map((p) => [p.reference, p.bookingRef, p.customerName, p.unit, p.method, p.status, p.amount, p.createdAt.slice(0, 10)]),
      };
    }
    if (type === "customers") {
      return {
        summary: [["New customers", customers.length], ["Active", customers.filter((c) => c.active).length]],
        columns: ["Name", "Email", "Phone", "Joined", "Bookings", "Total paid", "Active"],
        rows: readCollection("customers").map((c) => {
          const mine = readBookings().filter((b) => b.userId === c.id);
          return [c.name, c.email, c.phone, c.createdAt.slice(0, 10), mine.length, sum(mine, (b) => b.amountPaid), c.active ? "yes" : "no"];
        }),
      };
    }
    // business activity: one row per business
    const units = ["restaurant", "hotel", "club"];
    return {
      summary: [["Bookings", bookings.length], ["Revenue", sum(payments.filter((p) => p.status === "success"), (p) => p.amount)]],
      columns: ["Business", "Bookings", "Cancelled", "Guests", "Booked value", "Money received"],
      rows: units.map((u) => {
        const mine = bookings.filter((b) => b.unit === u);
        return [u, mine.length, mine.filter((b) => b.status === "cancelled").length, sum(mine, (b) => b.guests), sum(mine, (b) => b.total), sum(payments.filter((p) => p.unit === u && p.status === "success"), (p) => p.amount)];
      }),
    };
  },
};

const qs = (params = {}) => Object.fromEntries(Object.entries(params).filter(([, v]) => v !== "" && v != null));

const realAdmin = {
  overview: () => get(`${A}/overview`),
  bookings: (f) => get(`${A}/bookings`, qs(f)),
  booking: (ref) => get(`${A}/bookings/${ref}`),
  updateBooking: (ref, patch) => put(`${A}/bookings/${ref}`, patch),
  recordPayment: (ref, body) => post(`${A}/bookings/${ref}/payments`, body),
  payments: (f) => get(`${A}/payments`, qs(f)),
  markRefunded: (ref) => post(`${A}/bookings/${ref}/refund`, {}),
  customers: (f) => get(`${A}/customers`, qs(f)),
  customer: (id) => get(`${A}/customers/${id}`),
  updateCustomer: (id, patch) => put(`${A}/customers/${id}`, patch),
  list: (name) => get(`${A}/content/${name}`),
  save: (name, record) => (record.id === undefined ? post(`${A}/content/${name}`, record) : put(`${A}/content/${name}/${record.id}`, record)),
  remove: (name, id) => del(`${A}/content/${name}/${id}`),
  upload: async (file) => {
    const form = new FormData();
    form.append("file", file);
    return post(`${A}/uploads`, form);
  },
  report: (type, range) => get(`${A}/reports/${type}`, qs(range)),
};

export const adminApi = IS_MOCK ? mockAdmin : realAdmin;
