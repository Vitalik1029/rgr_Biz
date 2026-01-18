<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use Carbon\Carbon;

class UpdateOrderStatuses extends Command
{
    // Имя команды для запуска вручную
    protected $signature = 'orders:update-status';
    protected $description = 'Обновляет статусы заказов на основе времени';

    public function handle()
    {
        // 1. Ищем заказы "new", созданные более 5 минут назад -> переводим в "work"
        $newOrders = Order::where('status', 'new')
            ->where('created_at', '<=', Carbon::now()->subMinutes(5))
            ->get();

        foreach ($newOrders as $order) {
            $order->update(['status' => 'work']);
            $this->info("Заказ #{$order->id} переведен в работу.");
        }

        // 2. Ищем заказы "work". Считаем длительность услуг и проверяем, прошло ли время.
        // Мы считаем, что работа началась, когда статус изменился на "work" (updated_at)
        $workOrders = Order::where('status', 'work')->with('services')->get();

        foreach ($workOrders as $order) {
            // Суммируем длительность всех услуг в заказе
            $totalDuration = $order->services->sum('duration_minutes');
            
            // Время окончания = Время начала работы + Длительность
            $finishTime = $order->updated_at->addMinutes($totalDuration);

            // Если текущее время больше времени окончания -> "done"
            if (Carbon::now()->greaterThanOrEqualTo($finishTime)) {
                $order->update(['status' => 'done']);
                $this->info("Заказ #{$order->id} выполнен и отправлен в историю.");
            }
        }
    }
}