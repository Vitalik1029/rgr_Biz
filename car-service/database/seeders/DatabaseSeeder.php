<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\Mechanic;
use App\Models\Service;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Создаем тестового пользователя для входа
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

        // Создаем мастеров
        Mechanic::create(['name' => 'Иван Петров', 'specialization' => 'Ходовая часть', 'schedule' => 'Пн-Пт 09:00-18:00']);
        Mechanic::create(['name' => 'Сергей Сидоров', 'specialization' => 'Электрика', 'schedule' => 'Пн-Пт 09:00-18:00']);
        Mechanic::create(['name' => 'Алексей Смирнов', 'specialization' => 'Двигатели', 'schedule' => 'Пн-Пт 09:00-18:00']);

        // Создаем услуги
        Service::create(['name' => 'Замена масла', 'price' => 1500, 'duration_minutes' => 30]);
        Service::create(['name' => 'Диагностика ходовой', 'price' => 1000, 'duration_minutes' => 45]);
        Service::create(['name' => 'Замена колодок', 'price' => 2000, 'duration_minutes' => 60]);
        Service::create(['name' => 'Ремонт генератора', 'price' => 5000, 'duration_minutes' => 120]);

        // Создаем клиентов
        Client::create(['name' => 'Дмитрий Иванов', 'phone' => '89001112233', 'car_model' => 'Toyota Camry']);
        Client::create(['name' => 'Елена Козлова', 'phone' => '89005556677', 'car_model' => 'Ford Focus']);
    }
}