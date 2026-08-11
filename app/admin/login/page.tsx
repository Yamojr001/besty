"use client";

import { useState } from "react";
import Link from "next/link";
import { Flame, ArrowLeft, Lock, User, Eye, EyeOff } from "lucide-react";
import { useRouter } from "next/navigation";

export default function AdminLogin() {
  const [username, setUsername] = useState("");
  const [password, setPassword] = useState("");
  const [showPassword, setShowPassword] = useState(false);
  const [isSubmitting, setIsSubmitting] = useState(false);
  const router = useRouter();

  const handleLogin = (e: React.FormEvent) => {
    e.preventDefault();
    setIsSubmitting(true);
    // Mock login delay
    setTimeout(() => {
      setIsSubmitting(false);
      router.push("/admin/dashboard");
    }, 1200);
  };

  return (
    <div className="min-h-screen flex flex-col sm:flex-row bg-background">
      {/* Left Panel: Branding / Visuals */}
      <div className="hidden sm:flex flex-col flex-1 bg-primary relative overflow-hidden text-primary-foreground p-12 justify-between">
        <div className="absolute inset-0 bg-black/10 z-10" />
        <div className="absolute -left-[10%] -top-[10%] w-[50%] h-[50%] bg-white/10 rounded-full blur-[80px]" />
        
        <Link href="/" className="relative z-20 flex items-center gap-2 hover:opacity-80 transition-opacity w-fit">
          <ArrowLeft className="h-5 w-5" />
          <span className="font-medium">Return to Public Portal</span>
        </Link>
        
        <div className="relative z-20 space-y-6 max-w-lg">
          <div className="bg-white/20 p-4 rounded-2xl w-fit backdrop-blur-md">
            <Flame className="h-10 w-10 text-white" />
          </div>
          <h1 className="text-5xl font-black tracking-tight leading-tight">
            Command Center
          </h1>
          <p className="text-primary-foreground/80 text-lg font-medium leading-relaxed">
            Secure administrative portal for FUD Fire Service officers to manage, dispatch, and resolve incident reports in real-time.
          </p>
        </div>
        
        <div className="relative z-20">
          <p className="text-sm text-primary-foreground/60 font-medium">
            Authorized Personnel Only
          </p>
        </div>
      </div>

      {/* Right Panel: Login Form */}
      <div className="flex-1 flex flex-col justify-center items-center p-6 sm:p-12 lg:p-24 bg-muted/20 relative">
        {/* Mobile back link */}
        <Link href="/" className="sm:hidden absolute top-6 left-6 flex items-center text-sm font-medium text-muted-foreground">
          <ArrowLeft className="mr-2 h-4 w-4" />
          Back
        </Link>

        <div className="w-full max-w-sm space-y-10 animate-in fade-in slide-in-from-bottom-4 duration-500">
          <div className="space-y-3 text-center sm:text-left">
            <h2 className="text-3xl font-extrabold tracking-tight">Welcome back</h2>
            <p className="text-muted-foreground">Sign in to your officer account.</p>
          </div>

          <form onSubmit={handleLogin} className="space-y-6">
            <div className="space-y-4">
              <div className="space-y-2">
                <label className="text-sm font-semibold">Username or ID</label>
                <div className="relative group">
                  <div className="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <User className="h-5 w-5 text-muted-foreground group-focus-within:text-primary transition-colors" />
                  </div>
                  <input
                    type="text"
                    required
                    value={username}
                    onChange={(e) => setUsername(e.target.value)}
                    className="block w-full h-12 pl-10 pr-3 rounded-xl border bg-background text-sm placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all shadow-sm"
                    placeholder="e.g. aisha.officer"
                  />
                </div>
              </div>

              <div className="space-y-2">
                <div className="flex items-center justify-between">
                  <label className="text-sm font-semibold">Password</label>
                </div>
                <div className="relative group">
                  <div className="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <Lock className="h-5 w-5 text-muted-foreground group-focus-within:text-primary transition-colors" />
                  </div>
                  <input
                    type={showPassword ? "text" : "password"}
                    required
                    value={password}
                    onChange={(e) => setPassword(e.target.value)}
                    className="block w-full h-12 pl-10 pr-10 rounded-xl border bg-background text-sm placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all shadow-sm"
                    placeholder="••••••••"
                  />
                  <div className="absolute inset-y-0 right-0 pr-3 flex items-center">
                    <button
                      type="button"
                      onClick={() => setShowPassword(!showPassword)}
                      className="text-muted-foreground hover:text-foreground focus:outline-none transition-colors"
                    >
                      {showPassword ? <EyeOff className="h-5 w-5" /> : <Eye className="h-5 w-5" />}
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <button
              type="submit"
              disabled={isSubmitting || !username || !password}
              className="w-full h-12 inline-flex items-center justify-center rounded-xl bg-primary px-8 text-base font-semibold text-primary-foreground shadow-lg transition-all hover:bg-primary/90 hover:-translate-y-0.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none"
            >
              {isSubmitting ? (
                <div className="flex items-center">
                  <svg className="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                    <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  Authenticating...
                </div>
              ) : (
                "Sign In"
              )}
            </button>
          </form>
          
          <div className="text-center text-sm text-muted-foreground">
            <p>Protected by FUD Secure Auth</p>
          </div>
        </div>
      </div>
    </div>
  );
}
