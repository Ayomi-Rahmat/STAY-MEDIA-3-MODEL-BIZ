import { useEffect, useState } from "react";

export const inputClass =
  "w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-ink placeholder:text-gray-400 focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20 disabled:bg-gray-100";

export const STATUS_TONE = { pending: "amber", confirmed: "green", completed: "blue", cancelled: "red" };
export const PAY_TONE = { not_required: "gray", unpaid: "red", deposit_paid: "amber", paid: "green", refund_pending: "amber", refunded: "gray", success: "green", failed: "red" };
export const PAY_TEXT = { not_required: "No payment", unpaid: "Unpaid", deposit_paid: "Deposit paid", paid: "Paid", refund_pending: "Refund due", refunded: "Refunded", success: "Successful", failed: "Failed" };

// Downloads rows as a spreadsheet-friendly CSV file.
export function downloadCsv(filename, columns, rows) {
  const cell = (value) => `"${String(value ?? "").replace(/"/g, '""')}"`;
  const text = [columns, ...rows].map((row) => row.map(cell).join(",")).join("\r\n");
  const url = URL.createObjectURL(new Blob(["﻿" + text], { type: "text/csv;charset=utf-8" }));
  const link = document.createElement("a");
  link.href = url;
  link.download = filename;
  link.click();
  URL.revokeObjectURL(url);
}


// Loads data with a loading/error state. `load` runs again whenever a value in `deps` changes or `reload()` is called.
export function useLoad(load, deps) {
  const [tick, setTick] = useState(0);
  const key = JSON.stringify([...deps, tick]);
  const [state, setState] = useState({ key: null, data: null, error: "" });
  useEffect(() => {
    let live = true;
    load()
      .then((data) => live && setState({ key, data, error: "" }))
      .catch((e) => live && setState({ key, data: null, error: e.message ?? "Something went wrong." }));
    return () => {
      live = false;
    };
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [key]);
  return { data: state.data, error: state.key === key ? state.error : "", loading: state.key !== key, reload: () => setTick((n) => n + 1) };
}

export const UNIT_LABEL = { restaurant: "Restaurant", hotel: "Hotel", club: "Club" };
