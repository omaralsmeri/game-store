<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GameController extends Controller
{

    private function games()
    {
        $games = [
            1 => [
                'name' => 'Minecraft',
                'price' => 30,
                'category' => 'Adventure',
                'platform' => 'PC'
            ],

            2 => [
                'name' => 'GTA V',
                'price' => 40,
                'category' => 'Action',
                'platform' => 'PC'
            ],
            3 => [
                'name' => 'EA FC 26',
                'price' => 70,
                'category' => 'Sports',
                'platform' => 'PS5'
            ],
            4 => [
                'name' => 'Red Dead Redemption 2',
                'price' => 60,
                'category' => 'Action',
                'platform' => 'PC'
            ],

            5 => [
                'name' => 'Forza Horizon 5',
                'price' => 55,
                'category' => 'Racing',
                'platform' => '	Xbox'
            ]

        ];
        return $games;
    }

    public function dashboard()
    {
        $games = $this->games();
        $totalGames = count($games);

        return view('admin.dashboard', ['totalGames' => $totalGames]);
    }
    public function index()
    {
        $games = $this->games();
        return view('games.index', ['games' => $games]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $game = $this->games();
        if (!isset($game[$id])) {
            abort(404);
        }

        return view('games.show', ['game' => $game[$id]]);


    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

}
