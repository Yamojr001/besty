"use client";

import Link from "next/link";
import { 
  Flame, 
  Activity, 
  AlertTriangle, 
  CheckCircle2, 
  Search,
  Filter,
  MoreVertical,
  ChevronRight
} from "lucide-react";

export default function Dashboard() {
  const stats = [
    { name: "Active Incidents", value: "3", icon: Flame, color: "text-primary", bg: "bg-primary/10" },
    { name: "In Progress", value: "8", icon: Activity, color: "text-orange-500", bg: "bg-orange-500/10" },
    { name: "Resolved Today", value: "14", icon: CheckCircle2, color: "text-green-500", bg: "bg-green-500/10" },
    { name: "High Priority", value: "2", icon: AlertTriangle, color: "text-destructive", bg: "bg-destructive/10" },
  ];

  const recentReports = [
    { id: "ODR-7F3K9A", type: "Fire", location: "Science Faculty Block B", date: "10:42 AM, Today", status: "In Progress", statusColor: "text-orange-500 bg-orange-500/10" },
    { id: "ODR-2B9M4C", type: "Flood", location: "Student Hostel C", date: "09:15 AM, Today", status: "Resolved", statusColor: "text-green-500 bg-green-500/10" },
    { id: "ODR-9X1L8P", type: "Gas Leak", location: "Chemistry Lab 4", date: "08:30 AM, Today", status: "Pending", statusColor: "text-primary bg-primary/10" },
    { id: "ODR-5N2J7V", type: "Accident", location: "Main Gate", date: "Yesterday", status: "Resolved", statusColor: "text-green-500 bg-green-500/10" },
    { id: "ODR-4K8H2M", type: "Fire", location: "Library Archive", date: "Yesterday", status: "Resolved", statusColor: "text-green-500 bg-green-500/10" },
  ];

  return (
    <div className="space-y-8 animate-in fade-in duration-500">
      
      {/* Stats Overview */}
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
        {stats.map((stat) => (
          <div key={stat.name} className="bg-background rounded-2xl p-6 border shadow-sm hover:shadow-md transition-shadow">
            <div className="flex items-center justify-between mb-4">
              <div className={`p-3 rounded-xl ${stat.bg}`}>
                <stat.icon className={`h-6 w-6 ${stat.color}`} />
              </div>
              <span className="text-sm font-medium text-muted-foreground">Today</span>
            </div>
            <div>
              <h3 className="text-3xl font-black text-foreground">{stat.value}</h3>
              <p className="text-sm font-medium text-muted-foreground">{stat.name}</p>
            </div>
          </div>
        ))}
      </div>

      {/* Main Content Area */}
      <div className="bg-background border rounded-2xl shadow-sm overflow-hidden flex flex-col">
        {/* Table Header / Toolbar */}
        <div className="p-4 md:p-6 border-b flex flex-col sm:flex-row items-center justify-between gap-4">
          <h3 className="text-lg font-bold">Recent Incidents</h3>
          
          <div className="flex items-center gap-3 w-full sm:w-auto">
            <div className="relative group flex-1 sm:w-64">
              <Search className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground group-focus-within:text-primary transition-colors" />
              <input 
                type="text" 
                placeholder="Search reference or location..." 
                className="w-full h-10 pl-9 pr-4 rounded-lg border bg-muted/50 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:bg-background transition-all"
              />
            </div>
            <button className="h-10 px-3 rounded-lg border bg-background hover:bg-muted text-sm font-medium flex items-center gap-2 transition-colors">
              <Filter className="h-4 w-4" />
              <span className="hidden sm:inline">Filter</span>
            </button>
          </div>
        </div>

        {/* Data Table */}
        <div className="overflow-x-auto">
          <table className="w-full text-sm text-left">
            <thead className="bg-muted/50 text-muted-foreground text-xs uppercase font-semibold">
              <tr>
                <th className="px-6 py-4 rounded-tl-lg">Reference</th>
                <th className="px-6 py-4">Type</th>
                <th className="px-6 py-4">Location</th>
                <th className="px-6 py-4">Reported</th>
                <th className="px-6 py-4">Status</th>
                <th className="px-6 py-4 text-right rounded-tr-lg">Action</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-border">
              {recentReports.map((report) => (
                <tr key={report.id} className="hover:bg-muted/30 transition-colors group">
                  <td className="px-6 py-4 font-mono font-medium text-primary">{report.id}</td>
                  <td className="px-6 py-4 font-medium flex items-center gap-2">
                    {report.type === "Fire" && <Flame className="h-4 w-4 text-primary" />}
                    {report.type === "Flood" && <Activity className="h-4 w-4 text-blue-500" />}
                    {report.type === "Gas Leak" && <AlertTriangle className="h-4 w-4 text-yellow-500" />}
                    {report.type === "Accident" && <Activity className="h-4 w-4 text-purple-500" />}
                    {report.type}
                  </td>
                  <td className="px-6 py-4 text-muted-foreground">{report.location}</td>
                  <td className="px-6 py-4 text-muted-foreground">{report.date}</td>
                  <td className="px-6 py-4">
                    <span className={`inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold ${report.statusColor}`}>
                      {report.status}
                    </span>
                  </td>
                  <td className="px-6 py-4 text-right">
                    <Link 
                      href={`/admin/dashboard/reports/${report.id}`}
                      className="inline-flex items-center justify-center p-2 rounded-lg text-muted-foreground hover:bg-primary hover:text-primary-foreground transition-colors"
                    >
                      <ChevronRight className="h-4 w-4" />
                    </Link>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
        
        {/* Pagination */}
        <div className="p-4 border-t flex items-center justify-between text-sm text-muted-foreground bg-muted/20">
          <span>Showing 1 to 5 of 24 entries</span>
          <div className="flex gap-1">
            <button className="px-3 py-1 rounded border bg-background hover:bg-muted disabled:opacity-50">Prev</button>
            <button className="px-3 py-1 rounded border bg-primary text-primary-foreground">1</button>
            <button className="px-3 py-1 rounded border bg-background hover:bg-muted">2</button>
            <button className="px-3 py-1 rounded border bg-background hover:bg-muted">3</button>
            <button className="px-3 py-1 rounded border bg-background hover:bg-muted">Next</button>
          </div>
        </div>
      </div>
    </div>
  );
}
