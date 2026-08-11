"use client";

import { useState } from "react";
import Link from "next/link";
import { Flame, ArrowLeft, Search, Clock, Activity, CheckCircle2 } from "lucide-react";

export default function TrackPage() {
  const [reference, setReference] = useState("");
  const [isSearching, setIsSearching] = useState(false);
  const [hasSearched, setHasSearched] = useState(false);

  const handleSearch = (e: React.FormEvent) => {
    e.preventDefault();
    if (!reference.trim()) return;
    
    setIsSearching(true);
    // Mock API call delay
    setTimeout(() => {
      setIsSearching(false);
      setHasSearched(true);
    }, 1500);
  };

  return (
    <div className="min-h-screen flex flex-col bg-muted/30">
      <header className="px-4 lg:px-6 h-16 flex items-center border-b bg-background sticky top-0 z-50">
        <Link href="/" className="inline-flex items-center text-sm font-medium text-muted-foreground hover:text-foreground transition-colors">
          <ArrowLeft className="mr-2 h-4 w-4" />
          Back to Home
        </Link>
        <div className="ml-auto flex items-center gap-2">
          <Flame className="h-5 w-5 text-primary" />
          <span className="font-bold tracking-tight">FUD Fire Service</span>
        </div>
      </header>

      <main className="flex-1 py-12 px-4 sm:px-6 flex flex-col items-center">
        <div className="w-full max-w-2xl space-y-8">
          <div className="text-center space-y-4">
            <div className="w-16 h-16 bg-primary/10 text-primary rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-sm">
              <Search className="w-8 h-8" />
            </div>
            <h1 className="text-3xl sm:text-4xl font-extrabold tracking-tight">Track Incident Status</h1>
            <p className="text-muted-foreground text-lg max-w-md mx-auto">Enter your reference code to view the real-time status of your report.</p>
          </div>

          <form onSubmit={handleSearch} className="relative group mx-auto w-full max-w-lg">
            <div className="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
              <Search className="h-5 w-5 text-muted-foreground group-focus-within:text-primary transition-colors" />
            </div>
            <input
              type="text"
              required
              value={reference}
              onChange={(e) => setReference(e.target.value.toUpperCase())}
              className="block w-full h-16 pl-12 pr-32 rounded-2xl border-2 bg-background text-lg font-medium placeholder:text-muted-foreground focus:outline-none focus:ring-4 focus:ring-primary/20 focus:border-primary transition-all shadow-sm"
              placeholder="e.g. ODR-7F3K9A"
            />
            <div className="absolute inset-y-0 right-2 flex items-center">
              <button
                type="submit"
                disabled={isSearching || !reference}
                className="h-12 px-6 bg-primary text-primary-foreground font-semibold rounded-xl hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary disabled:opacity-50 transition-transform hover:-translate-y-0.5 active:translate-y-0 shadow-md"
              >
                {isSearching ? "Searching..." : "Track"}
              </button>
            </div>
          </form>

          {hasSearched && (
            <div className="mt-12 animate-in fade-in slide-in-from-bottom-4 duration-500 bg-background border rounded-3xl shadow-sm p-6 sm:p-8">
              <div className="flex flex-col sm:flex-row items-start justify-between gap-4 border-b pb-6 mb-6">
                <div>
                  <p className="text-sm text-muted-foreground mb-1">Reference Code</p>
                  <h2 className="text-2xl font-black tracking-widest text-foreground">{reference || "ODR-7F3K9A"}</h2>
                </div>
                <div className="bg-orange-100 dark:bg-orange-900/30 text-orange-600 px-4 py-2 rounded-full font-bold text-sm flex items-center shadow-sm">
                  <Activity className="w-4 h-4 mr-2" />
                  In Progress
                </div>
              </div>

              <div className="space-y-8 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-border before:to-transparent">
                
                {/* Step 1: Received */}
                <div className="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                  <div className="flex items-center justify-center w-10 h-10 rounded-full border-4 border-background bg-green-500 text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2">
                    <CheckCircle2 className="w-5 h-5" />
                  </div>
                  <div className="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-4 rounded-2xl border bg-muted/20">
                    <div className="flex items-center justify-between mb-1">
                      <h4 className="font-bold text-foreground">Report Received</h4>
                      <time className="text-xs font-medium text-muted-foreground">10:42 AM</time>
                    </div>
                    <p className="text-sm text-muted-foreground">Your report has been successfully logged into the system.</p>
                  </div>
                </div>

                {/* Step 2: In Progress */}
                <div className="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                  <div className="flex items-center justify-center w-10 h-10 rounded-full border-4 border-background bg-primary text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2">
                    <Activity className="w-5 h-5 animate-pulse" />
                  </div>
                  <div className="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-4 rounded-2xl border bg-background shadow-sm border-primary/20">
                    <div className="flex items-center justify-between mb-1">
                      <h4 className="font-bold text-primary">Team Dispatched</h4>
                      <time className="text-xs font-medium text-primary/70">10:45 AM</time>
                    </div>
                    <p className="text-sm text-muted-foreground">Emergency response team (Unit 4) has been assigned and is en route to Science Faculty Block B.</p>
                  </div>
                </div>

                {/* Step 3: Resolved */}
                <div className="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group">
                  <div className="flex items-center justify-center w-10 h-10 rounded-full border-4 border-background bg-muted text-muted-foreground shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2">
                    <Clock className="w-5 h-5" />
                  </div>
                  <div className="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-4 rounded-2xl border border-transparent opacity-50 grayscale">
                    <div className="flex items-center justify-between mb-1">
                      <h4 className="font-bold text-muted-foreground">Resolved</h4>
                    </div>
                    <p className="text-sm text-muted-foreground">Pending resolution by the officer on site.</p>
                  </div>
                </div>

              </div>
            </div>
          )}
        </div>
      </main>
    </div>
  );
}
