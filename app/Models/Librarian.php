<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Librarian extends Model
{
    use HasFactory;

    protected $fillable = [
        'employeeId',
        'name',
        'email',
        'phone',
        'position',
        'hireDate'
    ];

    protected $casts = [
        'hireDate' => 'date'
    ];

    // Should have only ONE user() method
    public function user()
    {
        return $this->morphOne(User::class, 'userable');
    }
}
class Librarian extends Model
{
    use HasFactory;

    protected $fillable = [
        'employeeId',
        'name',
        'email',
        'phone',
        'position',
        'hireDate'
    ];

    protected $casts = [
        'hireDate' => 'date'
    ];

    public function user()
    {
        return $this->morphOne(User::class, 'userable');
    }
}