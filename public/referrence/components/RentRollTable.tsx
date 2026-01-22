import { Link } from 'react-router-dom';
import { format } from 'date-fns';
import { CheckCircle2, MoreHorizontal, Mail, FileText, Clock } from 'lucide-react';
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/components/ui/table';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { TenantRentStatus } from '@/types/tenant';
import { cn } from '@/lib/utils';

interface RentRollTableProps {
  data: TenantRentStatus[];
}

const statusConfig = {
  paid: {
    label: 'Paid',
    variant: 'paid' as const,
    icon: CheckCircle2,
  },
  unpaid: {
    label: 'Unpaid',
    variant: 'unpaid' as const,
    icon: null,
  },
  late: {
    label: 'Late',
    variant: 'late' as const,
    icon: Clock,
  },
};

export function RentRollTable({ data }: RentRollTableProps) {
  const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'USD',
      minimumFractionDigits: 0,
    }).format(amount);
  };

  return (
    <div className="rounded-lg border border-border bg-card">
      <Table>
        <TableHeader>
          <TableRow className="hover:bg-transparent">
            <TableHead className="font-semibold">Tenant Name</TableHead>
            <TableHead className="font-semibold">Unit</TableHead>
            <TableHead className="font-semibold text-right">Rent Amount</TableHead>
            <TableHead className="font-semibold">Due Date</TableHead>
            <TableHead className="font-semibold">Status</TableHead>
            <TableHead className="font-semibold">Last Payment</TableHead>
            <TableHead className="w-[50px]"></TableHead>
          </TableRow>
        </TableHeader>
        <TableBody>
          {data.map((item) => {
            const config = statusConfig[item.status];
            const StatusIcon = config.icon;

            return (
              <TableRow
                key={item.tenant.id}
                className={cn(
                  'transition-colors',
                  item.status === 'paid' && 'bg-success/5',
                  item.status === 'late' && 'bg-destructive/5'
                )}
              >
                <TableCell>
                  <Link
                    to={`/tenant/${item.tenant.id}`}
                    className="font-medium text-foreground hover:text-primary hover:underline"
                  >
                    {item.tenant.name}
                  </Link>
                </TableCell>
                <TableCell className="text-muted-foreground">
                  {item.tenant.unit}
                </TableCell>
                <TableCell className="text-right font-medium">
                  {formatCurrency(item.tenant.rentAmount)}
                </TableCell>
                <TableCell className="text-muted-foreground">
                  {item.tenant.dueDate}st of month
                </TableCell>
                <TableCell>
                  <Badge variant={config.variant} className="gap-1">
                    {StatusIcon && <StatusIcon className="h-3 w-3" />}
                    {config.label}
                    {item.status === 'paid' && item.payment?.receiptSent && (
                      <CheckCircle2 className="h-3 w-3 ml-0.5" />
                    )}
                  </Badge>
                </TableCell>
                <TableCell className="text-muted-foreground">
                  {item.lastPaymentDate
                    ? format(new Date(item.lastPaymentDate), 'MMM d, yyyy')
                    : '—'}
                </TableCell>
                <TableCell>
                  <DropdownMenu>
                    <DropdownMenuTrigger asChild>
                      <Button variant="ghost" size="icon" className="h-8 w-8">
                        <MoreHorizontal className="h-4 w-4" />
                      </Button>
                    </DropdownMenuTrigger>
                    <DropdownMenuContent align="end" className="bg-popover">
                      <DropdownMenuItem className="cursor-pointer">
                        <Mail className="mr-2 h-4 w-4" />
                        Send Reminder
                      </DropdownMenuItem>
                      <DropdownMenuItem className="cursor-pointer">
                        <FileText className="mr-2 h-4 w-4" />
                        View Ledger
                      </DropdownMenuItem>
                    </DropdownMenuContent>
                  </DropdownMenu>
                </TableCell>
              </TableRow>
            );
          })}
        </TableBody>
      </Table>
    </div>
  );
}
