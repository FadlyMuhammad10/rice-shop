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
import { Eye, EyeOff, Package } from "lucide-react";
import { useState } from "react";

function LoginPage() {
    const [email, setEmail] = useState("");
    const [password, setPassword] = useState("");
    const [showPassword, setShowPassword] = useState(false);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState("");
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
                <p className="text-muted-foreground">Selamat datang kembali</p>
            </div>
            <Card className="border-2">
                <CardHeader className="space-y-1">
                    <CardTitle className="text-2xl font-bold text-center">
                        Masuk
                    </CardTitle>
                    <CardDescription className="text-center">
                        Masukkan email dan password Anda untuk melanjutkan
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <form className="space-y-4">
                        <div className="space-y-2">
                            <Label htmlFor="email">Email</Label>
                            <Input
                                id="email"
                                type="email"
                                placeholder="nama@example.com"
                                value={email}
                                onChange={(e) => setEmail(e.target.value)}
                                required
                                disabled={loading}
                                className="h-11"
                            />
                        </div>

                        <div className="space-y-2">
                            <div className="flex items-center justify-between">
                                <Label htmlFor="password">Password</Label>
                                <Link
                                    href="/forgot-password"
                                    className="text-sm text-primary hover:underline"
                                    tabIndex={-1}
                                >
                                    Lupa password?
                                </Link>
                            </div>
                            <div className="relative">
                                <Input
                                    id="password"
                                    type={showPassword ? "text" : "password"}
                                    placeholder="Masukkan password"
                                    value={password}
                                    onChange={(e) =>
                                        setPassword(e.target.value)
                                    }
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
                                "Masuk"
                            )}
                        </Button>

                        <div className="relative my-6">
                            <div className="absolute inset-0 flex items-center">
                                <span className="w-full border-t" />
                            </div>
                            <div className="relative flex justify-center text-xs uppercase">
                                <span className="bg-background px-2 text-muted-foreground">
                                    Atau
                                </span>
                            </div>
                        </div>

                        <div className="text-center text-sm">
                            Belum punya akun?{" "}
                            <Link
                                href="/register"
                                className="text-primary font-medium hover:underline"
                            >
                                Daftar sekarang
                            </Link>
                        </div>
                    </form>
                </CardContent>
            </Card>
            <p className="text-center text-sm text-muted-foreground mt-6">
                Dengan masuk, Anda menyetujui{" "}
                <Link href="/terms" className="text-primary hover:underline">
                    Syarat & Ketentuan
                </Link>{" "}
                dan{" "}
                <Link href="/privacy" className="text-primary hover:underline">
                    Kebijakan Privasi
                </Link>{" "}
                kami
            </p>
        </div>
    );
}

LoginPage.layout = (page) => <AuthLayout>{page}</AuthLayout>;

export default LoginPage;
