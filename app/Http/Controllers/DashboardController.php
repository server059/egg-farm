<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EggProduction;
use App\Models\Barn;
use App\Models\Line;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'daily');
        
        $dailyStats = $this->getDailyStats();
        $weeklyStats = $this->getWeeklyStats();
        $monthlyStats = $this->getMonthlyStats();
        $yearlyStats = $this->getYearlyStats();
        
        $barns = Barn::with('lines')->get();
        $totalBarns = $barns->count();
        $totalLines = Line::count();
        
        return view('dashboard.index', compact(
            'dailyStats',
            'weeklyStats',
            'monthlyStats',
            'yearlyStats',
            'period',
            'barns',
            'totalBarns',
            'totalLines'
        ));
    }
    
    private function getDailyStats()
    {
        $today = now()->toDateString();
        
        $productions = EggProduction::whereDate('date', $today)->get();
        
        $totalEggs = $productions->sum('eggs_collected');
        $totalDeadChickens = $productions->sum('dead_chickens');
        $recordCount = $productions->count();
        
        $byBarn = EggProduction::whereDate('date', $today)
            ->with('line.barn')
            ->get()
            ->groupBy('line.barn.name')
            ->map(function($items) {
                return [
                    'eggs' => $items->sum('eggs_collected'),
                    'dead' => $items->sum('dead_chickens'),
                    'count' => $items->count()
                ];
            });
        
        return [
            'date' => $today,
            'totalEggs' => $totalEggs,
            'totalDeadChickens' => $totalDeadChickens,
            'recordCount' => $recordCount,
            'byBarn' => $byBarn,
            'chartData' => $this->getDailyChartData()
        ];
    }
    
    private function getWeeklyStats()
    {
        $startDate = now()->subDays(6)->toDateString();
        $endDate = now()->toDateString();
        
        $productions = EggProduction::whereBetween('date', [$startDate, $endDate])->get();
        
        $totalEggs = $productions->sum('eggs_collected');
        $totalDeadChickens = $productions->sum('dead_chickens');
        $avgEggsPerDay = $productions->count() > 0 ? round($totalEggs / 7, 2) : 0;
        
        $dailyBreakdown = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $dayProductions = EggProduction::whereDate('date', $date)->get();
            $dailyBreakdown[] = [
                'date' => $date,
                'day' => now()->subDays($i)->format('D'),
                'eggs' => $dayProductions->sum('eggs_collected'),
                'dead' => $dayProductions->sum('dead_chickens')
            ];
        }
        
        return [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalEggs' => $totalEggs,
            'totalDeadChickens' => $totalDeadChickens,
            'avgEggsPerDay' => $avgEggsPerDay,
            'dailyBreakdown' => $dailyBreakdown,
            'chartData' => $this->getWeeklyChartData()
        ];
    }
    
    private function getMonthlyStats()
    {
        $startDate = now()->subDays(29)->toDateString();
        $endDate = now()->toDateString();
        
        $productions = EggProduction::whereBetween('date', [$startDate, $endDate])->get();
        
        $totalEggs = $productions->sum('eggs_collected');
        $totalDeadChickens = $productions->sum('dead_chickens');
        $avgEggsPerDay = $productions->count() > 0 ? round($totalEggs / 30, 2) : 0;
        
        $weeklyBreakdown = [];
        for ($week = 0; $week < 4; $week++) {
            $weekStart = now()->subDays(29 - ($week * 7))->toDateString();
            $weekEnd = now()->subDays(29 - ($week * 7) - 6)->toDateString();
            
            $weekProductions = EggProduction::whereBetween('date', [$weekEnd, $weekStart])->get();
            $weeklyBreakdown[] = [
                'week' => 'Week ' . ($week + 1),
                'eggs' => $weekProductions->sum('eggs_collected'),
                'dead' => $weekProductions->sum('dead_chickens')
            ];
        }
        
        return [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalEggs' => $totalEggs,
            'totalDeadChickens' => $totalDeadChickens,
            'avgEggsPerDay' => $avgEggsPerDay,
            'weeklyBreakdown' => $weeklyBreakdown,
            'chartData' => $this->getMonthlyChartData()
        ];
    }
    
    private function getYearlyStats()
    {
        $startDate = now()->subDays(364)->toDateString();
        $endDate = now()->toDateString();
        
        $productions = EggProduction::whereBetween('date', [$startDate, $endDate])->get();
        
        $totalEggs = $productions->sum('eggs_collected');
        $totalDeadChickens = $productions->sum('dead_chickens');
        $avgEggsPerDay = $productions->count() > 0 ? round($totalEggs / 365, 2) : 0;
        
        $monthlyBreakdown = [];
        for ($month = 11; $month >= 0; $month--) {
            $monthStart = now()->subMonths($month)->startOfMonth()->toDateString();
            $monthEnd = now()->subMonths($month)->endOfMonth()->toDateString();
            
            $monthProductions = EggProduction::whereBetween('date', [$monthStart, $monthEnd])->get();
            $monthlyBreakdown[] = [
                'month' => now()->subMonths($month)->format('M'),
                'eggs' => $monthProductions->sum('eggs_collected'),
                'dead' => $monthProductions->sum('dead_chickens')
            ];
        }
        
        return [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalEggs' => $totalEggs,
            'totalDeadChickens' => $totalDeadChickens,
            'avgEggsPerDay' => $avgEggsPerDay,
            'monthlyBreakdown' => $monthlyBreakdown,
            'chartData' => $this->getYearlyChartData()
        ];
    }
    
    private function getDailyChartData()
    {
        $today = now()->toDateString();
        $productions = EggProduction::whereDate('date', $today)
            ->with('line.barn')
            ->get()
            ->groupBy('line.barn.name');
        
        return [
            'labels' => $productions->keys()->toArray(),
            'eggs' => $productions->map(fn($items) => $items->sum('eggs_collected'))->values()->toArray(),
            'dead' => $productions->map(fn($items) => $items->sum('dead_chickens'))->values()->toArray()
        ];
    }
    
    private function getWeeklyChartData()
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $dayProductions = EggProduction::whereDate('date', $date)->get();
            $data[] = [
                'label' => now()->subDays($i)->format('D'),
                'eggs' => $dayProductions->sum('eggs_collected'),
                'dead' => $dayProductions->sum('dead_chickens')
            ];
        }
        
        return [
            'labels' => array_column($data, 'label'),
            'eggs' => array_column($data, 'eggs'),
            'dead' => array_column($data, 'dead')
        ];
    }
    
    private function getMonthlyChartData()
    {
        $data = [];
        for ($week = 0; $week < 4; $week++) {
            $weekStart = now()->subDays(29 - ($week * 7))->toDateString();
            $weekEnd = now()->subDays(29 - ($week * 7) - 6)->toDateString();
            
            $weekProductions = EggProduction::whereBetween('date', [$weekEnd, $weekStart])->get();
            $data[] = [
                'label' => 'W' . ($week + 1),
                'eggs' => $weekProductions->sum('eggs_collected'),
                'dead' => $weekProductions->sum('dead_chickens')
            ];
        }
        
        return [
            'labels' => array_column($data, 'label'),
            'eggs' => array_column($data, 'eggs'),
            'dead' => array_column($data, 'dead')
        ];
    }
    
    private function getYearlyChartData()
    {
        $data = [];
        for ($month = 11; $month >= 0; $month--) {
            $monthStart = now()->subMonths($month)->startOfMonth()->toDateString();
            $monthEnd = now()->subMonths($month)->endOfMonth()->toDateString();
            
            $monthProductions = EggProduction::whereBetween('date', [$monthStart, $monthEnd])->get();
            $data[] = [
                'label' => now()->subMonths($month)->format('M'),
                'eggs' => $monthProductions->sum('eggs_collected'),
                'dead' => $monthProductions->sum('dead_chickens')
            ];
        }
        
        return [
            'labels' => array_column($data, 'label'),
            'eggs' => array_column($data, 'eggs'),
            'dead' => array_column($data, 'dead')
        ];
    }
}
