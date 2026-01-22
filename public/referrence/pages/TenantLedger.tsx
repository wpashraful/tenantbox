import { useMemo } from 'react';
import { useParams, Link } from 'react-router-dom';
import { format } from 'date-fns';
import {
  ArrowLeft,
  Mail,
  Phone,
  Calendar,
  DollarSign,
  FileText,
  CheckCircle2,
  Clock,
} from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/components/ui/table';
import { Header } from '@/components/Header';
import { tenants, payments } from '@/data/mockData';
import { cn } from '@/lib/utils';

export default function TenantLedger() {
  const { id } = useParams<{ id: string }>();

  const tenant = useMemo(() => {
    return tenants.find((t) => t.id === id);
  }, [id]);

  const tenantPayments = useMemo(() => {
    return payments
      .filter((p) => p.tenantId === id)
      .sort((a, b) => new Date(b.datePaid).getTime() - new Date(a.datePaid).getTime());
  }, [id]);

  const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'USD',
      minimumFractionDigits: 0,
    }).format(amount);
  };

  const getMonthName = (monthStr: string) => {
    const [year, month] = monthStr.split('-');
    return format(new Date(parseInt(year), parseInt(month) - 1), 'MMMM yyyy');
  };

  if (!tenant) {
    return (
      <div className="min-h-screen bg-background">
        <Header />
        <main className="container py-8">
          <p className="text-muted-foreground">Tenant not found.</p>
          <Link to="/">
            <Button variant="outline" className="mt-4">
              <ArrowLeft className="mr-2 h-4 w-4" />
              Back to Dashboard
            </Button>
          </Link>
        </main>
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-background">
      <Header />
      
      <main className="container py-8">
        {/* Back Button */}
        <Link to="/">
          <Button variant="ghost" className="mb-6 -ml-2 text-muted-foreground hover:text-foreground">
            <ArrowLeft className="mr-2 h-4 w-4" />
            Back to Dashboard
          </Button>
        </Link>

        {/* Page Header */}
        <div className="mb-8">
          <h1 className="text-2xl font-bold text-foreground">
            {tenant.name}
            <span className="ml-2 text-lg font-normal text-muted-foreground">
              - Unit {tenant.unit}
            </span>
          </h1>
        </div>

        {/* Info Cards */}
        <div className="mb-8 grid gap-4 sm:grid-cols-2">
          {/* Lease Information */}
          <Card className="animate-fade-in border-border bg-card">
            <CardHeader className="pb-3">
              <CardTitle className="text-base font-semibold text-foreground">
                Lease Information
              </CardTitle>
            </CardHeader>
            <CardContent className="space-y-3">
              <div className="flex items-center gap-3 text-sm">
                <DollarSign className="h-4 w-4 text-muted-foreground" />
                <span className="text-muted-foreground">Monthly Rent:</span>
                <span className="font-medium text-foreground">
                  {formatCurrency(tenant.rentAmount)}
                </span>
              </div>
              <div className="flex items-center gap-3 text-sm">
                <Calendar className="h-4 w-4 text-muted-foreground" />
                <span className="text-muted-foreground">Lease Period:</span>
                <span className="font-medium text-foreground">
                  {format(new Date(tenant.leaseStart), 'MMM d, yyyy')} -{' '}
                  {format(new Date(tenant.leaseEnd), 'MMM d, yyyy')}
                </span>
              </div>
              <div className="flex items-center gap-3 text-sm">
                <Calendar className="h-4 w-4 text-muted-foreground" />
                <span className="text-muted-foreground">Due Date:</span>
                <span className="font-medium text-foreground">
                  {tenant.dueDate}st of each month
                </span>
              </div>
            </CardContent>
          </Card>

          {/* Contact Information */}
          <Card className="animate-fade-in border-border bg-card" style={{ animationDelay: '0.1s' }}>
            <CardHeader className="pb-3">
              <CardTitle className="text-base font-semibold text-foreground">
                Contact Information
              </CardTitle>
            </CardHeader>
            <CardContent className="space-y-3">
              <div className="flex items-center gap-3 text-sm">
                <Mail className="h-4 w-4 text-muted-foreground" />
                <a
                  href={`mailto:${tenant.email}`}
                  className="font-medium text-primary hover:underline"
                >
                  {tenant.email}
                </a>
              </div>
              <div className="flex items-center gap-3 text-sm">
                <Phone className="h-4 w-4 text-muted-foreground" />
                <span className="font-medium text-foreground">{tenant.phone}</span>
              </div>
            </CardContent>
          </Card>
        </div>

        {/* Payment History Table */}
        <div className="space-y-4">
          <h2 className="text-lg font-semibold text-foreground">
            Payment History
            <span className="ml-2 text-sm font-normal text-muted-foreground">(2023)</span>
          </h2>

          <div className="rounded-lg border border-border bg-card">
            <Table>
              <TableHeader>
                <TableRow className="hover:bg-transparent">
                  <TableHead className="font-semibold">Month</TableHead>
                  <TableHead className="font-semibold text-right">Amount Paid</TableHead>
                  <TableHead className="font-semibold">Date Paid</TableHead>
                  <TableHead className="font-semibold">Status</TableHead>
                  <TableHead className="font-semibold">Receipt</TableHead>
                </TableRow>
              </TableHeader>
              <TableBody>
                {tenantPayments.length === 0 ? (
                  <TableRow>
                    <TableCell colSpan={5} className="text-center text-muted-foreground py-8">
                      No payment history found.
                    </TableCell>
                  </TableRow>
                ) : (
                  tenantPayments.map((payment) => (
                    <TableRow
                      key={payment.id}
                      className={cn(
                        'transition-colors',
                        payment.status === 'paid' && 'bg-success/5',
                        payment.status === 'late' && 'bg-destructive/5'
                      )}
                    >
                      <TableCell className="font-medium">
                        {getMonthName(payment.month)}
                      </TableCell>
                      <TableCell className="text-right font-medium">
                        {formatCurrency(payment.amount)}
                      </TableCell>
                      <TableCell className="text-muted-foreground">
                        {format(new Date(payment.datePaid), 'MMM d, yyyy')}
                      </TableCell>
                      <TableCell>
                        <Badge
                          variant={payment.status === 'paid' ? 'paid' : 'late'}
                          className="gap-1"
                        >
                          {payment.status === 'paid' ? (
                            <CheckCircle2 className="h-3 w-3" />
                          ) : (
                            <Clock className="h-3 w-3" />
                          )}
                          {payment.status === 'paid' ? 'On Time' : 'Late'}
                        </Badge>
                      </TableCell>
                      <TableCell>
                        {payment.receiptSent && (
                          <Button
                            variant="ghost"
                            size="sm"
                            className="gap-1 text-primary hover:text-primary"
                          >
                            <FileText className="h-4 w-4" />
                            View PDF
                          </Button>
                        )}
                      </TableCell>
                    </TableRow>
                  ))
                )}
              </TableBody>
            </Table>
          </div>
        </div>
      </main>
    </div>
  );
}
