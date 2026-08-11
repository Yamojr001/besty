"use client";

import { useState } from "react";
import Link from "next/link";
import { Flame, ArrowLeft, UploadCloud, AlertCircle, CheckCircle2 } from "lucide-react";

export default function ReportPage() {
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [isSuccess, setIsSuccess] = useState(false);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setIsSubmitting(true);
    // Mock API call delay
    setTimeout(() => {
      setIsSubmitting(false);
      setIsSuccess(true);
    }, 1500);
  };

  if (isSuccess) {
    return (
      <div className="min-h-screen flex items-center justify-center bg-muted/30 p-4">
        <div className="max-w-md w-full bg-background rounded-3xl shadow-xl border p-8 text-center space-y-6 animate-in fade-in zoom-in duration-500">
          <div className="w-20 h-20 bg-green-100 dark:bg-green-900/30 text-green-600 rounded-full flex items-center justify-center mx-auto">
            <CheckCircle2 className="w-10 h-10" />
          </div>
          <div className="space-y-2">
            <h2 className="text-2xl font-bold">Report Submitted!</h2>
            <p className="text-muted-foreground">Your incident report has been received. Emergency services have been notified.</p>
          </div>
          <div className="bg-muted p-4 rounded-xl border border-border">
            <p className="text-sm text-muted-foreground mb-1">Your Tracking Reference Code</p>
            <p className="text-3xl font-black tracking-widest text-primary">ODR-7F3K9A</p>
          </div>
          <Link
            href="/track"
            className="w-full inline-flex h-12 items-center justify-center rounded-xl bg-primary px-8 text-base font-medium text-primary-foreground shadow-lg transition-all hover:bg-primary/90 hover:-translate-y-1"
          >
            Track Status Now
          </Link>
          <Link href="/" className="block text-sm text-muted-foreground hover:text-foreground">
            Return to Home
          </Link>
        </div>
      </div>
    );
  }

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

      <main className="flex-1 py-8 px-4 sm:px-6">
        <div className="max-w-3xl mx-auto space-y-8">
          <div className="space-y-2 text-center sm:text-left">
            <h1 className="text-3xl sm:text-4xl font-extrabold tracking-tight">Report an Incident</h1>
            <p className="text-muted-foreground text-lg">Please provide accurate details so our response team can act quickly.</p>
          </div>

          <form onSubmit={handleSubmit} className="bg-background border rounded-3xl shadow-sm p-6 sm:p-8 space-y-8">
            {/* Section 1: Reporter Info */}
            <div className="space-y-4">
              <h3 className="text-xl font-bold flex items-center border-b pb-2">
                <span className="bg-primary/10 text-primary w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm">1</span>
                Reporter Information
              </h3>
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div className="space-y-2">
                  <label className="text-sm font-semibold">Full Name</label>
                  <input required type="text" className="w-full h-11 rounded-xl border bg-transparent px-3 py-2 text-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary disabled:cursor-not-allowed disabled:opacity-50" placeholder="John Doe" />
                </div>
                <div className="space-y-2">
                  <label className="text-sm font-semibold">Phone Number</label>
                  <input required type="tel" className="w-full h-11 rounded-xl border bg-transparent px-3 py-2 text-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary disabled:cursor-not-allowed disabled:opacity-50" placeholder="08012345678" />
                </div>
              </div>
            </div>

            {/* Section 2: Incident Info */}
            <div className="space-y-4">
              <h3 className="text-xl font-bold flex items-center border-b pb-2">
                <span className="bg-primary/10 text-primary w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm">2</span>
                Incident Details
              </h3>
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div className="space-y-2">
                  <label className="text-sm font-semibold">Incident Type</label>
                  <select required className="w-full h-11 rounded-xl border bg-transparent px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    <option value="">Select type...</option>
                    <option value="fire">Fire Breakout</option>
                    <option value="flood">Flooding</option>
                    <option value="gas">Gas Leak</option>
                    <option value="accident">Accident / Medical</option>
                    <option value="other">Other</option>
                  </select>
                </div>
                <div className="space-y-2">
                  <label className="text-sm font-semibold">Location / Landmark</label>
                  <input required type="text" className="w-full h-11 rounded-xl border bg-transparent px-3 py-2 text-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary" placeholder="e.g. Science Faculty Block B" />
                </div>
                <div className="space-y-2 sm:col-span-2">
                  <label className="text-sm font-semibold">Description</label>
                  <textarea required rows={4} className="w-full rounded-xl border bg-transparent px-3 py-2 text-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary resize-none" placeholder="Provide additional details about the situation..." />
                </div>
              </div>
            </div>

            {/* Section 3: Evidence */}
            <div className="space-y-4">
              <h3 className="text-xl font-bold flex items-center border-b pb-2">
                <span className="bg-primary/10 text-primary w-8 h-8 rounded-full flex items-center justify-center mr-3 text-sm">3</span>
                Photo Evidence <span className="text-muted-foreground font-normal text-sm ml-2">(Optional)</span>
              </h3>
              <div className="border-2 border-dashed rounded-2xl p-8 flex flex-col items-center justify-center text-center hover:bg-muted/50 transition-colors cursor-pointer group">
                <div className="p-4 bg-primary/5 rounded-full mb-4 group-hover:bg-primary/10 transition-colors">
                  <UploadCloud className="w-8 h-8 text-primary" />
                </div>
                <p className="text-sm font-semibold mb-1">Click to upload or drag and drop</p>
                <p className="text-xs text-muted-foreground">PNG, JPG or WEBP (Max 3MB)</p>
                <input type="file" className="hidden" multiple accept="image/*" />
              </div>
            </div>

            {/* Submit */}
            <div className="pt-4 flex flex-col sm:flex-row items-center justify-between gap-4">
              <div className="flex items-center text-sm text-muted-foreground bg-destructive/10 text-destructive px-3 py-2 rounded-lg font-medium">
                <AlertCircle className="w-4 h-4 mr-2" />
                Misuse of this system is a punishable offense.
              </div>
              <button
                type="submit"
                disabled={isSubmitting}
                className="w-full sm:w-auto inline-flex h-12 items-center justify-center rounded-xl bg-primary px-8 text-base font-medium text-primary-foreground shadow-lg transition-all hover:bg-primary/90 hover:-translate-y-1 hover:shadow-xl disabled:opacity-50 disabled:pointer-events-none disabled:transform-none"
              >
                {isSubmitting ? (
                  <div className="flex items-center">
                    <svg className="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                      <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                      <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Submitting...
                  </div>
                ) : (
                  "Submit Report Now"
                )}
              </button>
            </div>
          </form>
        </div>
      </main>
    </div>
  );
}
