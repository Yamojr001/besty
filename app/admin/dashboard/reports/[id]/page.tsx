import Link from "next/link";
import { 
  ArrowLeft, 
  MapPin, 
  Clock, 
  User, 
  Phone, 
  Mail, 
  Image as ImageIcon,
  CheckCircle2,
  AlertCircle,
  FileText,
  MessageSquare
} from "lucide-react";

export default function ReportDetail({ params }: { params: { id: string } }) {
  // Mock data based on the route param
  const report = {
    id: params.id || "ODR-7F3K9A",
    type: "Fire Breakout",
    status: "In Progress",
    statusColor: "text-orange-500 bg-orange-500/10",
    date: "Oct 24, 2026 - 10:42 AM",
    location: "Science Faculty Block B, 2nd Floor",
    description: "There is a large fire in the chemistry lab on the second floor. Thick black smoke is coming out of the windows. The alarm is ringing but we need the fire service immediately.",
    reporter: {
      name: "Ahmad Sani",
      phone: "08030000001",
      email: "ahmad.sani@student.fud.edu.ng",
      id: "FCP/CSC/20/1001"
    },
    images: [1, 2], // mock image placeholders
    logs: [
      { id: 1, action: "Report Received", user: "System", time: "10:42 AM", note: "Incident logged via public portal." },
      { id: 2, action: "Status Changed: In Progress", user: "Aisha Officer", time: "10:45 AM", note: "Unit 4 dispatched to the location. ETA 5 minutes." },
    ]
  };

  return (
    <div className="space-y-6 animate-in fade-in duration-500 max-w-5xl mx-auto">
      {/* Header Actions */}
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div className="flex items-center gap-4">
          <Link 
            href="/admin/dashboard" 
            className="p-2 rounded-xl bg-background border hover:bg-muted transition-colors"
          >
            <ArrowLeft className="h-5 w-5" />
          </Link>
          <div>
            <div className="flex items-center gap-3">
              <h1 className="text-2xl font-black">{report.id}</h1>
              <span className={`px-3 py-1 rounded-full text-xs font-bold ${report.statusColor}`}>
                {report.status}
              </span>
            </div>
            <p className="text-sm text-muted-foreground">{report.date}</p>
          </div>
        </div>

        <div className="flex gap-2">
          <button className="px-4 py-2 bg-background border rounded-xl text-sm font-semibold hover:bg-muted transition-colors">
            Print Report
          </button>
          <button className="px-4 py-2 bg-primary text-primary-foreground rounded-xl text-sm font-semibold hover:bg-primary/90 transition-colors shadow-md shadow-primary/20">
            Update Status
          </button>
        </div>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {/* Left Column: Details */}
        <div className="lg:col-span-2 space-y-6">
          {/* Main Info Card */}
          <div className="bg-background rounded-2xl border shadow-sm p-6 space-y-6">
            <div className="flex items-start gap-4 pb-6 border-b">
              <div className="p-4 bg-primary/10 rounded-2xl text-primary shrink-0">
                <AlertCircle className="h-8 w-8" />
              </div>
              <div>
                <h2 className="text-xl font-bold mb-1">{report.type}</h2>
                <div className="flex items-center text-muted-foreground text-sm font-medium">
                  <MapPin className="h-4 w-4 mr-1" />
                  {report.location}
                </div>
              </div>
            </div>

            <div>
              <h3 className="text-sm font-bold text-muted-foreground uppercase tracking-wider mb-2 flex items-center">
                <FileText className="h-4 w-4 mr-2" /> Description
              </h3>
              <p className="text-foreground leading-relaxed">
                {report.description}
              </p>
            </div>

            {/* Images */}
            {report.images.length > 0 && (
              <div>
                <h3 className="text-sm font-bold text-muted-foreground uppercase tracking-wider mb-3 flex items-center">
                  <ImageIcon className="h-4 w-4 mr-2" /> Evidence Photos
                </h3>
                <div className="grid grid-cols-2 sm:grid-cols-3 gap-4">
                  {report.images.map((img) => (
                    <div key={img} className="aspect-video bg-muted rounded-xl border border-border flex items-center justify-center relative overflow-hidden group cursor-pointer">
                      <ImageIcon className="h-8 w-8 text-muted-foreground/30" />
                      <div className="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span className="text-white text-xs font-semibold">View Full</span>
                      </div>
                    </div>
                  ))}
                </div>
              </div>
            )}
          </div>

          {/* Action Log */}
          <div className="bg-background rounded-2xl border shadow-sm p-6">
            <h3 className="text-lg font-bold mb-6 flex items-center">
              <Clock className="h-5 w-5 mr-2 text-primary" /> Response Timeline
            </h3>
            
            <div className="space-y-6 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px before:h-full before:w-0.5 before:bg-gradient-to-b before:from-border before:to-transparent">
              {report.logs.map((log, index) => (
                <div key={log.id} className="relative flex items-start group">
                  <div className={`flex items-center justify-center w-10 h-10 rounded-full border-4 border-background shadow shrink-0 z-10 ${index === report.logs.length - 1 ? 'bg-primary text-primary-foreground' : 'bg-muted text-muted-foreground'}`}>
                    <CheckCircle2 className="w-5 h-5" />
                  </div>
                  <div className="ml-4 p-4 rounded-2xl border bg-muted/10 w-full">
                    <div className="flex items-center justify-between mb-1">
                      <h4 className="font-bold text-sm">{log.action}</h4>
                      <time className="text-xs font-medium text-muted-foreground">{log.time}</time>
                    </div>
                    <p className="text-xs text-muted-foreground mb-2">by {log.user}</p>
                    {log.note && (
                      <div className="bg-background p-3 rounded-xl border text-sm text-foreground/80 flex items-start gap-2">
                        <MessageSquare className="h-4 w-4 text-muted-foreground shrink-0 mt-0.5" />
                        <p>{log.note}</p>
                      </div>
                    )}
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>

        {/* Right Column: Reporter Info */}
        <div className="space-y-6">
          <div className="bg-background rounded-2xl border shadow-sm p-6">
            <h3 className="text-sm font-bold text-muted-foreground uppercase tracking-wider mb-4 flex items-center">
              <User className="h-4 w-4 mr-2" /> Reporter Details
            </h3>
            
            <div className="space-y-4">
              <div className="flex items-center gap-3">
                <div className="h-12 w-12 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold text-lg">
                  {report.reporter.name.charAt(0)}
                </div>
                <div>
                  <p className="font-bold">{report.reporter.name}</p>
                  <p className="text-xs text-muted-foreground">{report.reporter.id}</p>
                </div>
              </div>
              
              <div className="pt-4 border-t space-y-3">
                <div className="flex items-center gap-3 text-sm">
                  <div className="p-2 bg-muted rounded-lg shrink-0">
                    <Phone className="h-4 w-4 text-muted-foreground" />
                  </div>
                  <a href={`tel:${report.reporter.phone}`} className="font-medium hover:text-primary transition-colors">
                    {report.reporter.phone}
                  </a>
                </div>
                <div className="flex items-center gap-3 text-sm">
                  <div className="p-2 bg-muted rounded-lg shrink-0">
                    <Mail className="h-4 w-4 text-muted-foreground" />
                  </div>
                  <a href={`mailto:${report.reporter.email}`} className="font-medium hover:text-primary transition-colors truncate">
                    {report.reporter.email}
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  );
}
