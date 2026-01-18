<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model {
    protected $fillable = ['client_id', 'mechanic_id', 'status', 'total_cost'];

    public function client() {
        return $this->belongsTo(Client::class);
    }
    public function mechanic() {
        return $this->belongsTo(Mechanic::class);
    }
    public function services() {
        return $this->belongsToMany(Service::class);
    }
}