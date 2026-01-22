import { useState, useMemo } from 'react';
import { Plus, DollarSign, Clock, AlertTriangle } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Header } from '@/components/Header';
import { SummaryCard } from '@/components/SummaryCard';
import { RentRollTable } from '@/components/RentRollTable';
import { RecordPaymentDialog } from '@/components/RecordPaymentDialog';
import { tenants, payments } from '@/data/mockData';
import { TenantRentStatus } from '@/types/tenant';

export default function Dashboard() {
  const [isPaymentDialogOpen, setIsPaymentDialogOpen] = useState(false);

  const currentMonth = '2023-10';

  const rentStatus: TenantRentStatus[] = useMemo(() => {
    return tenants.map((tenant) => {
      const monthPayment = payments.find(
        (p) => p.tenantId === tenant.id && p.month === currentMonth
      );
      const lastPayment = payments
        .filter((p) => p.tenantId === tenant.id)
        .sort((a, b) => new Date(b.datePaid).getTime() - new Date(a.datePaid).getTime())[0];

      let status: 'paid' | 'unpaid' | 'late';
      if (monthPayment) {
        status = monthPayment.status;
      } else {
        // Check if we're past due date (for demo, assume we're on Oct 10)
        status = new Date().getDate() > tenant.dueDate ? 'late' : 'unpaid';
      }

      return {
        tenant,
        status,
        lastPaymentDate: lastPayment?.datePaid || null,
        payment: monthPayment || null,
      };
    });
  }, []);

  const stats = useMemo(() => {
    const totalRent = tenants.reduce((sum, t) => sum + t.rentAmount, 0);
    const collected = rentStatus
      .filter((r) => r.status === 'paid' || r.status === 'late')
      .reduce((sum, r) => sum + (r.payment?.amount || 0), 0);
    const pendingCount = rentStatus.filter((r) => r.status === 'unpaid').length;
    const pendingAmount = rentStatus
      .filter((r) => r.status === 'unpaid')
      .reduce((sum, r) => sum + r.tenant.rentAmount, 0);
    const overdueCount = rentStatus.filter(
      (r) => r.status === 'late' && !r.payment
    ).length;
    const overdueAmount = rentStatus
      .filter((r) => r.status === 'late' && !r.payment)
      .reduce((sum, r) => sum + r.tenant.rentAmount, 0);

    return {
      totalRent,
      collected,
      pendingCount,
      pendingAmount,
      overdueCount,
      overdueAmount,
    };
  }, [rentStatus]);

  const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'USD',
      minimumFractionDigits: 0,
    }).format(amount);
  };

  return (
    <div className="min-h-screen bg-background">
      <Header />
      
      <main className="container py-8">
        {/* Page Header */}
        <div className="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <h1 className="text-2xl font-bold text-foreground">Dashboard</h1>
            <p className="text-muted-foreground">
              Manage your rental payments and track tenant history
            </p>
          </div>
          <Button
            size="lg"
            onClick={() => setIsPaymentDialogOpen(true)}
            className="gap-2 shadow-lg shadow-primary/25"
          >
            <Plus className="h-5 w-5" />
            Record Payment
          </Button>
        </div>

        {/* Summary Cards */}
        <div className="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
          <SummaryCard
            title="Collected This Month"
            value={`${formatCurrency(stats.collected)} / ${formatCurrency(stats.totalRent)}`}
            icon={DollarSign}
            variant="success"
          />
          <SummaryCard
            title="Pending"
            value={formatCurrency(stats.pendingAmount)}
            subtitle={`${stats.pendingCount} tenant${stats.pendingCount !== 1 ? 's' : ''} haven't paid`}
            icon={Clock}
            variant="warning"
          />
          <SummaryCard
            title="Overdue"
            value={formatCurrency(stats.overdueAmount)}
            subtitle={stats.overdueCount > 0 ? `${stats.overdueCount} past due date` : 'All caught up!'}
            icon={AlertTriangle}
            variant="destructive"
          />
        </div>

        {/* Rent Roll Table */}
        <div className="space-y-4">
          <div className="flex items-center justify-between">
            <h2 className="text-lg font-semibold text-foreground">
              Current Month's Rent Roll
              <span className="ml-2 text-sm font-normal text-muted-foreground">
                (October 2023)
              </span>
            </h2>
          </div>
          <RentRollTable data={rentStatus} />
        </div>
      </main>

      <RecordPaymentDialog
        open={isPaymentDialogOpen}
        onOpenChange={setIsPaymentDialogOpen}
      />
    </div>
  );
}
