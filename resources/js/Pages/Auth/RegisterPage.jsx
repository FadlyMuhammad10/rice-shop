import AuthLayout from "@/components/AuthLayout";
import { Button } from "@/components/ui/button";
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from "@/components/ui/card";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Link } from "@inertiajs/react";
import { Check, Eye, EyeOff, Package } from "lucide-react";
import { useState } from "react";

function RegisterPage() {
    const [showPassword, setShowPassword] = useState(false);
    const [showConfirmPassword, setShowConfirmPassword] = useState(false);
    const [agreeTerms, setAgreeTerms] = useState(false);
    const [error, setError] = useState("");
    const [loading, setLoading] = useState(false);
    return (
        <div>
            <div className="text-center mb-8">
                <Link
                    href="/"
                    className="inline-flex items-center gap-2 text-primary mb-4"
                >
                    <Package className="h-10 w-10" />
                    <span className="text-3xl font-bold">RiceShop</span>
                </Link>
                <p className="text-muted-foreground">Buat akun baru Anda</p>
            </div>
            <Card className="border-2">
                <CardHeader className="space-y-1">
                    <CardTitle className="text-2xl font-bold text-center">
                        Daftar
                    </CardTitle>
                    <CardDescription className="text-center">
                        Isi formulir di bawah untuk membuat akun
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <form className="space-y-4">
                        <div className="space-y-2">
                            <Label htmlFor="full_name">Nama Lengkap</Label>
                            <Input
                                id="full_name"
                                name="full_name"
                                type="text"
                                placeholder="John Doe"
                                required
                                disabled={loading}
                                className="h-11"
                            />
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="email">Email</Label>
                            <Input
                                id="email"
                                name="email"
                                type="email"
                                placeholder="nama@example.com"
                                required
                                disabled={loading}
                                className="h-11"
                            />
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="phone">Nomor Telepon</Label>
                            <Input
                                id="phone"
                                name="phone"
                                type="tel"
                                placeholder="081234567890"
                                required
                                disabled={loading}
                                className="h-11"
                            />
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="password">Password</Label>
                            <div className="relative">
                                <Input
                                    id="password"
                                    name="password"
                                    type={showPassword ? "text" : "password"}
                                    placeholder="Minimal 6 karakter"
                                    required
                                    disabled={loading}
                                    className="h-11 pr-10"
                                />
                                <button
                                    type="button"
                                    onClick={() =>
                                        setShowPassword(!showPassword)
                                    }
                                    className="absolute right-3 top-1/2 -translate-y-1/2 text-muted-foreground hover:text-foreground transition-colors"
                                    tabIndex={-1}
                                >
                                    {showPassword ? (
                                        <EyeOff className="h-4 w-4" />
                                    ) : (
                                        <Eye className="h-4 w-4" />
                                    )}
                                </button>
                            </div>
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="confirmPassword">
                                Konfirmasi Password
                            </Label>
                            <div className="relative">
                                <Input
                                    id="confirmPassword"
                                    name="confirmPassword"
                                    type={
                                        showConfirmPassword
                                            ? "text"
                                            : "password"
                                    }
                                    placeholder="Ulangi password"
                                    required
                                    disabled={loading}
                                    className="h-11 pr-10"
                                />
                                <button
                                    type="button"
                                    onClick={() =>
                                        setShowConfirmPassword(
                                            !showConfirmPassword
                                        )
                                    }
                                    className="absolute right-3 top-1/2 -translate-y-1/2 text-muted-foreground hover:text-foreground transition-colors"
                                    tabIndex={-1}
                                >
                                    {showConfirmPassword ? (
                                        <EyeOff className="h-4 w-4" />
                                    ) : (
                                        <Eye className="h-4 w-4" />
                                    )}
                                </button>
                            </div>
                        </div>

                        <div className="flex items-start gap-2">
                            <button
                                type="button"
                                onClick={() => setAgreeTerms(!agreeTerms)}
                                className={`mt-0.5 h-5 w-5 rounded border-2 flex items-center justify-center transition-colors ${
                                    agreeTerms
                                        ? "bg-primary border-primary"
                                        : "border-input hover:border-primary"
                                }`}
                                disabled={loading}
                            >
                                {agreeTerms && (
                                    <Check className="h-3 w-3 text-primary-foreground" />
                                )}
                            </button>
                            <Label
                                htmlFor="terms"
                                className="text-sm font-normal leading-relaxed"
                            >
                                Saya setuju dengan{" "}
                                <Link
                                    href="/terms"
                                    className="text-primary hover:underline"
                                >
                                    Syarat & Ketentuan
                                </Link>{" "}
                                dan{" "}
                                <Link
                                    href="/privacy"
                                    className="text-primary hover:underline"
                                >
                                    Kebijakan Privasi
                                </Link>
                            </Label>
                        </div>

                        {error && (
                            <div className="p-3 text-sm bg-destructive/10 text-destructive border border-destructive/20 rounded-lg">
                                {error}
                            </div>
                        )}

                        <Button
                            type="submit"
                            className="w-full h-11 text-base"
                            disabled={loading}
                        >
                            {loading ? (
                                <>
                                    <Loader2 className="mr-2 h-4 w-4 animate-spin" />
                                    Memproses...
                                </>
                            ) : (
                                "Daftar Sekarang"
                            )}
                        </Button>

                        <div className="text-center text-sm">
                            Sudah punya akun?{" "}
                            <Link
                                href="/login"
                                className="text-primary font-medium hover:underline"
                            >
                                Masuk di sini
                            </Link>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    );
}

RegisterPage.layout = (page) => <AuthLayout>{page}</AuthLayout>;

export default RegisterPage;
