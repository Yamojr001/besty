import Link from "next/link";
import { ArrowRight, Flame, ShieldAlert, PhoneCall, Activity, FileText, Search } from "lucide-react";

export default function Page() {
  return (
    <div className="flex flex-col min-h-[100dvh]">
      {/* Header */}
      <header className="px-4 lg:px-6 h-20 flex items-center border-b bg-background/80 backdrop-blur-md sticky top-0 z-50">
        <Link className="flex items-center justify-center gap-2" href="/">
          <div className="bg-primary p-2 rounded-xl text-primary-foreground">
            <Flame className="h-6 w-6" />
          </div>
          <span className="font-bold text-xl tracking-tight hidden sm:inline-block">
            FUD Fire Service
          </span>
        </Link>
        <nav className="ml-auto flex gap-4 sm:gap-6 items-center">
          <Link className="text-sm font-medium hover:text-primary transition-colors" href="/report">
            Report Incident
          </Link>
          <Link className="text-sm font-medium hover:text-primary transition-colors" href="/track">
            Track Status
          </Link>
          <Link className="text-sm font-medium hover:text-primary transition-colors hidden md:inline-block" href="/help">
            Help
          </Link>
          <div className="flex items-center gap-2 bg-destructive/10 text-destructive px-3 py-1.5 rounded-full font-semibold text-sm shadow-sm border border-destructive/20">
            <PhoneCall className="h-4 w-4" />
            <span>112</span>
          </div>
        </nav>
      </header>

      <main className="flex-1">
        {/* Hero Section */}
        <section className="w-full py-12 md:py-24 lg:py-32 xl:py-48 relative overflow-hidden flex flex-col items-center justify-center min-h-[80vh]">
          {/* Background effects */}
          <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-primary/10 via-background to-background pointer-events-none" />
          <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-primary/20 rounded-full blur-[100px] opacity-50 pointer-events-none" />
          
          <div className="container px-4 md:px-6 relative z-10 mx-auto">
            <div className="flex flex-col items-center space-y-8 text-center">
              <div className="space-y-4 max-w-3xl">
                <div className="inline-flex items-center rounded-full border border-primary/30 px-3 py-1 text-sm font-semibold transition-colors bg-primary/10 text-primary hover:bg-primary/20 backdrop-blur-sm">
                  <ShieldAlert className="mr-2 h-4 w-4" />
                  Online Disaster Report Management System
                </div>
                <h1 className="text-4xl font-extrabold tracking-tighter sm:text-5xl md:text-6xl lg:text-7xl/none bg-clip-text text-transparent bg-gradient-to-br from-foreground to-foreground/60 drop-shadow-sm pb-2">
                  Rapid Response Starts with You.
                </h1>
                <p className="mx-auto max-w-[700px] text-muted-foreground md:text-xl/relaxed lg:text-lg/relaxed xl:text-xl/relaxed font-medium">
                  Report fires, floods, or emergencies instantly. Track the response in real-time. We are here to keep the Federal University Dutse campus safe.
                </p>
              </div>
              
              <div className="flex flex-col sm:flex-row gap-4 w-full max-w-md mx-auto justify-center pt-4">
                <Link
                  href="/report"
                  className="inline-flex h-12 items-center justify-center rounded-xl bg-primary px-8 text-base font-medium text-primary-foreground shadow-xl shadow-primary/20 transition-all hover:bg-primary/90 hover:-translate-y-1 hover:shadow-2xl hover:shadow-primary/30 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 group"
                >
                  <FileText className="mr-2 h-5 w-5" />
                  Report an Incident
                  <ArrowRight className="ml-2 h-5 w-5 transition-transform group-hover:translate-x-1" />
                </Link>
                <Link
                  href="/track"
                  className="inline-flex h-12 items-center justify-center rounded-xl border-2 border-input bg-background/50 backdrop-blur-sm px-8 text-base font-medium shadow-sm transition-all hover:bg-accent hover:text-accent-foreground hover:-translate-y-1 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50"
                >
                  <Search className="mr-2 h-5 w-5" />
                  Track Status
                </Link>
              </div>
            </div>
          </div>
        </section>

        {/* Stats Section */}
        <section className="w-full py-16 md:py-24 bg-muted/30 border-y relative overflow-hidden">
          <div className="container px-4 md:px-6 mx-auto relative z-10">
            <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
              <div className="flex flex-col items-center justify-center p-8 bg-background/80 backdrop-blur-sm rounded-3xl shadow-sm border group hover:border-primary/50 transition-all hover:shadow-md">
                <div className="p-4 bg-primary/10 rounded-2xl mb-5 group-hover:scale-110 group-hover:bg-primary group-hover:text-primary-foreground transition-all duration-300">
                  <Activity className="h-8 w-8 text-primary group-hover:text-primary-foreground" />
                </div>
                <h3 className="text-5xl font-black tracking-tighter mb-2 text-foreground">24/7</h3>
                <p className="text-muted-foreground font-semibold text-lg">Active Monitoring</p>
              </div>
              <div className="flex flex-col items-center justify-center p-8 bg-background/80 backdrop-blur-sm rounded-3xl shadow-sm border group hover:border-primary/50 transition-all hover:shadow-md">
                <div className="p-4 bg-primary/10 rounded-2xl mb-5 group-hover:scale-110 group-hover:bg-primary group-hover:text-primary-foreground transition-all duration-300">
                  <Flame className="h-8 w-8 text-primary group-hover:text-primary-foreground" />
                </div>
                <h3 className="text-5xl font-black tracking-tighter mb-2 text-foreground">1,204</h3>
                <p className="text-muted-foreground font-semibold text-lg">Incidents Resolved</p>
              </div>
              <div className="flex flex-col items-center justify-center p-8 bg-background/80 backdrop-blur-sm rounded-3xl shadow-sm border group hover:border-primary/50 transition-all hover:shadow-md">
                <div className="p-4 bg-primary/10 rounded-2xl mb-5 group-hover:scale-110 group-hover:bg-primary group-hover:text-primary-foreground transition-all duration-300">
                  <ShieldAlert className="h-8 w-8 text-primary group-hover:text-primary-foreground" />
                </div>
                <h3 className="text-5xl font-black tracking-tighter mb-2 text-foreground">5 Min</h3>
                <p className="text-muted-foreground font-semibold text-lg">Avg. Response Time</p>
              </div>
            </div>
          </div>
        </section>
      </main>

      {/* Footer */}
      <footer className="w-full py-8 px-4 md:px-6 border-t bg-background">
        <div className="container mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
          <p className="text-sm text-muted-foreground font-medium">
            © {new Date().getFullYear()} Federal University Dutse Fire Service. All rights reserved.
          </p>
          <nav className="flex gap-6">
            <Link className="text-sm font-medium text-muted-foreground hover:text-primary transition-colors" href="/help">
              Terms of Service
            </Link>
            <Link className="text-sm font-medium text-muted-foreground hover:text-primary transition-colors" href="/help">
              Privacy Policy
            </Link>
            <Link className="text-sm font-medium text-muted-foreground hover:text-primary transition-colors" href="/admin/login">
              Officer Login
            </Link>
          </nav>
        </div>
      </footer>
    </div>
  );
}
