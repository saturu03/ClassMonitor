
import { Head, useForm } from "@inertiajs/react";
import { FormEvent, useState } from "react";

export default function Login() {
    const [showPassword, setShowPassword] = useState(false);

    const { data, setData, post, processing, errors } = useForm({
        email: "",
        password: "",
        remember: false,
    });

    const handleSubmit = (e: FormEvent) => {
        e.preventDefault();
        post("/login");
    };

    return (
        <>
            <Head title="Login - ClassMonitor" />

            <div className="min-h-screen bg-slate-50 flex flex-col items-center justify-center px-4 py-10">

                {/* Logo dan nama aplikasi */}
                <div className="mb-8 text-center">
                    <div className="flex items-center justify-center gap-3 mb-3">
                        <div className="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-600 text-white">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                strokeWidth="2"
                                className="h-7 w-7"
                            >
                                <path d="M2 8l10-5 10 5-10 5L2 8Z" />
                                <path d="M6 10v5c4 3 8 3 12 0v-5" />
                                <path d="M22 8v7" />
                            </svg>
                        </div>

                        <h1 className="text-3xl font-bold text-slate-900">
                            ClassMonitor
                        </h1>
                    </div>

                    <p className="text-sm text-slate-500">
                        Sistem Manajemen Komputer Laboratorium
                    </p>
                </div>

                {/* Kotak login */}
                <div className="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-md">

                    <div className="mb-7 text-center">
                        <h2 className="text-2xl font-bold text-slate-900">
                            Masuk ke akun Anda
                        </h2>

                        <p className="mt-2 text-sm text-slate-500">
                            Silakan login untuk melanjutkan
                        </p>
                    </div>

                    <form onSubmit={handleSubmit} className="space-y-5">

                        {/* Email */}
                        <div>
                            <label
                                htmlFor="email"
                                className="mb-2 block text-sm font-medium text-slate-700"
                            >
                                Email atau Username
                            </label>

                            <input
                                id="email"
                                type="text"
                                autoComplete="username"
                                value={data.email}
                                onChange={(e) =>
                                    setData("email", e.target.value)
                                }
                                placeholder="Masukkan email atau username"
                                required
                                className="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            />

                            {errors.email && (
                                <p className="mt-1 text-sm text-red-500">
                                    {errors.email}
                                </p>
                            )}
                        </div>

                        {/* Password */}
                        <div>
                            <label
                                htmlFor="password"
                                className="mb-2 block text-sm font-medium text-slate-700"
                            >
                                Password
                            </label>

                            <div className="relative">
                                <input
                                    id="password"
                                    type={showPassword ? "text" : "password"}
                                    autoComplete="current-password"
                                    value={data.password}
                                    onChange={(e) =>
                                        setData("password", e.target.value)
                                    }
                                    placeholder="Masukkan password"
                                    required
                                    className="w-full rounded-lg border border-slate-300 px-4 py-3 pr-16 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                                />

                                <button
                                    type="button"
                                    onClick={() =>
                                        setShowPassword(!showPassword)
                                    }
                                    className="absolute right-3 top-1/2 -translate-y-1/2 text-sm text-blue-600 hover:text-blue-800"
                                >
                                    {showPassword ? "Sembunyi" : "Lihat"}
                                </button>
                            </div>

                            {errors.password && (
                                <p className="mt-1 text-sm text-red-500">
                                    {errors.password}
                                </p>
                            )}
                        </div>

                        {/* Ingat saya */}
                        <div className="flex items-center justify-between">
                            <label className="flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                                <input
                                    type="checkbox"
                                    checked={data.remember}
                                    onChange={(e) =>
                                        setData("remember", e.target.checked)
                                    }
                                    className="h-4 w-4 rounded border-slate-300 accent-blue-600"
                                />
                                Ingat saya
                            </label>

                            <a
                                href="/forgot-password"
                                className="text-sm font-medium text-blue-600 hover:underline"
                            >
                                Lupa password?
                            </a>
                        </div>

                        {/* Tombol login */}
                        <button
                            type="submit"
                            disabled={processing}
                            className="w-full rounded-lg bg-blue-600 py-3 font-semibold text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            {processing ? "Sedang masuk..." : "Masuk"}
                        </button>
                    </form>

                    {/* Pemisah */}
                    <div className="my-6 flex items-center gap-4">
                        <div className="h-px flex-1 bg-slate-200" />
                        <span className="text-sm text-slate-400">atau</span>
                        <div className="h-px flex-1 bg-slate-200" />
                    </div>

                    {/* Login Google */}
                    <button
                        type="button"
                        disabled
                        className="w-full rounded-lg border border-slate-300 py-3 text-sm font-medium text-slate-600"
                    >
                        Masuk dengan Google
                    </button>

                    {/* Daftar akun */}
                    <p className="mt-6 text-center text-sm text-slate-500">
                        Belum punya akun?{" "}
                        <a
                            href="/register"
                            className="font-semibold text-blue-600 hover:underline"
                        >
                            Daftar di sini
                        </a>
                    </p>
                </div>

                {/* Footer */}
                <p className="mt-8 text-sm text-slate-400">
                    © 2026 ClassMonitor. Semua hak dilindungi.
                </p>
            </div>
        </>
    );
}
