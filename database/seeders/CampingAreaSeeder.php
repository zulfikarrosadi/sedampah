<?php

namespace Database\Seeders;

use App\Models\CampingArea;
use Illuminate\Database\Seeder;

class CampingAreaSeeder extends Seeder
{
  public function run(): void
  {
    $plots = [];

    // ZONE A: Sunrise Ridge (Top Cliff Overlook Facing Chasm, y = 175..265) - 8 Plots
    for ($i = 1; $i <= 8; $i++) {
      $plots[] = [
        'name' => "Sunrise Ridge A{$i}",
        'capacity' => $i <= 4 ? 4 : 6,
        'price_per_night' => $i <= 4 ? 185000 : 225000,
        'status' => 'available',
        'description' => 'Front-row ridge plot overlooking the eastern sunrise chasm and cloud sea.',
        'layout_coordinates' => [
          'x' => 75 + (($i - 1) * 135),
          'y' => 180,
          'width' => 115,
          'height' => 72,
          'zone' => 'Sunrise Ridge',
          'elevation' => '1,435 mdpl',
        ],
      ];
    }

    // ZONE B: Pine Grove (Mid-Left Woodland, y = 325..425) - 8 Plots (2 rows x 4)
    for ($i = 1; $i <= 8; $i++) {
      $col = ($i - 1) % 4;
      $row = intdiv($i - 1, 4);
      $plots[] = [
        'name' => "Pine Grove B{$i}",
        'capacity' => 4,
        'price_per_night' => 150000,
        'status' => $i === 7 ? 'maintenance' : 'available',
        'description' => 'Sheltered pine forest plot with natural windbreak and hammock trees.',
        'layout_coordinates' => [
          'x' => 75 + ($col * 125),
          'y' => 322 + ($row * 68),
          'width' => 108,
          'height' => 56,
          'zone' => 'Pine Grove',
          'elevation' => '1,415 mdpl',
        ],
      ];
    }

    // ZONE C: Mist Valley (Mid-Right Terrace, y = 325..425) - 8 Plots (2 rows x 4)
    for ($i = 1; $i <= 8; $i++) {
      $col = ($i - 1) % 4;
      $row = intdiv($i - 1, 4);
      $plots[] = [
        'name' => "Mist Valley C{$i}",
        'capacity' => 5,
        'price_per_night' => 165000,
        'status' => 'available',
        'description' => 'Terraced meadow plot catching morning valley mist along the east trail.',
        'layout_coordinates' => [
          'x' => 640 + ($col * 125),
          'y' => 322 + ($row * 68),
          'width' => 108,
          'height' => 56,
          'zone' => 'Mist Valley',
          'elevation' => '1,405 mdpl',
        ],
      ];
    }

    // ZONE D: Starlight Plateau (Lower Arrival-Adjacent Terrace, y = 485..595) - 8 Plots (2 rows x 4)
    for ($i = 1; $i <= 8; $i++) {
      $col = ($i - 1) % 4;
      $row = intdiv($i - 1, 4);
      $plots[] = [
        'name' => "Starlight Plateau D{$i}",
        'capacity' => $i >= 5 ? 8 : 6,
        'price_per_night' => $i >= 5 ? 250000 : 200000,
        'status' => 'available',
        'description' => 'Spacious flat terrace close to basecamp facilities, toilets, and campfire.',
        'layout_coordinates' => [
          'x' => 235 + ($col * 130) + ($col >= 2 ? 70 : 0),
          'y' => 482 + ($row * 66),
          'width' => 112,
          'height' => 54,
          'zone' => 'Starlight Plateau',
          'elevation' => '1,390 mdpl',
        ],
      ];
    }

    $validNames = array_column($plots, 'name');

    foreach ($plots as $plot) {
      CampingArea::updateOrCreate(
        ['name' => $plot['name']],
        $plot
      );
    }

    $legacyPlots = CampingArea::whereNotIn('name', $validNames)->get();

    foreach ($legacyPlots as $legacy) {
      $hasHistory = $legacy->reservations()->exists()
        || $legacy->reservationAreas()->exists();

      if (!$hasHistory) {
        $legacy->delete();
      } else {
        // Preserve foreign-key history while hiding from active booking & fixing coordinates
        $legacy->update([
          'status' => 'maintenance',
          'layout_coordinates' => [
            'x' => 235,
            'y' => 548,
            'width' => 100,
            'height' => 50,
            'zone' => 'Starlight Plateau',
            'elevation' => '1,390 mdpl',
          ],
        ]);
      }
    }
  }
}
