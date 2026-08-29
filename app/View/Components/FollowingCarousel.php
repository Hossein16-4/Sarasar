<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FollowingCarousel extends Component
{
    /**
     * @var array<int, array{name: string, accent: string}>
     */
    public array $users;

    public function __construct(array $users = [])
    {
        $this->users = $users ?: [
            ['name' => 'سارا', 'accent' => 'from-rose-400 via-pink-400 to-orange-300'],
            ['name' => 'نیلو', 'accent' => 'from-cyan-400 via-sky-400 to-indigo-400'],
            ['name' => 'آریا', 'accent' => 'from-violet-500 via-purple-400 to-fuchsia-300'],
            ['name' => 'مینا', 'accent' => 'from-emerald-500 via-teal-400 to-cyan-300'],
            ['name' => 'رضا', 'accent' => 'from-amber-400 via-orange-400 to-red-400'],
            ['name' => 'لیلا', 'accent' => 'from-pink-500 via-rose-400 to-red-300'],
            ['name' => 'آرمین', 'accent' => 'from-slate-600 via-gray-500 to-zinc-400'],
            ['name' => 'رویا', 'accent' => 'from-fuchsia-500 via-pink-500 to-violet-400'],
        ];
    }

    public function render(): View|Closure|string
    {
        return view('components.following-carousel');
    }
}
