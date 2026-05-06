import React, { useEffect, useRef, useState } from 'react';
import { Card, CardHeader, CardTitle, CardContent } from '@/components/ui/card';
import { Chart, ChartConfiguration, TooltipOptions } from 'chart.js/auto';

const InteractiveChart = () => {
  const chartRef = useRef<HTMLCanvasElement>(null);
  const [chartInstance, setChartInstance] = useState<Chart | null>(null);

  useEffect(() => {
    if (chartRef.current) {
      const ctx = chartRef.current.getContext('2d');

      if (ctx) {
        const config: ChartConfiguration = {
          type: 'line',
          data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [
              {
                label: 'Jumlah Transaksi',
                data: [2000, 5000, 10000, 15000, 12000, 18000, 22000, 25000, 30000, 35000, 38000, 42000],
                backgroundColor: 'rgba(78, 115, 223, 0.2)',
                borderColor: 'rgba(78, 115, 223, 1)',
                pointRadius: 5,
                pointBackgroundColor: (context) =>
                  context.parsed.y > 0 ? 'red' : 'rgba(78, 115, 223, 1)',
                pointBorderColor: 'rgba(78, 115, 223, 1)',
                tension: 0.4,
              },
            ],
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
              y: {
                beginAtZero: true,
                ticks: {
                  precision: 0,
                },
              },
            },
            plugins: {
              tooltip: {
                mode: 'index',
                intersect: false,
                callbacks: {
                  label: function (context) {
                    return `Transaksi: ${context.parsed.y}`;
                  },
                },
              },
            },
          },
        };

        const chart = new Chart(ctx, config);
        setChartInstance(chart);
      }
    }
  }, []);

  useEffect(() => {
    if (chartInstance) {
      chartInstance.options.plugins.tooltip = {
        ...(chartInstance.options.plugins.tooltip as TooltipOptions),
        mode: 'index',
        intersect: false,
        callbacks: {
          label: function (context) {
            return `Transaksi: ${context.parsed.y}`;
          },
        },
      };
      chartInstance.update();
    }
  }, [chartInstance]);

  return (
    <Card className="w-full max-w-4xl">
      <CardHeader>
        <CardTitle>Jumlah Transaksi Per Bulan</CardTitle>
      </CardHeader>
      <CardContent>
        <canvas ref={chartRef} />
      </CardContent>
    </Card>
  );
};

export default InteractiveChart;