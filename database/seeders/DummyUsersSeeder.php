<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Community;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class DummyUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menAvatars = $this->collectAvatars('men');
        $womenAvatars = $this->collectAvatars('women');

        $communities = Community::pluck('id')->all();

        $users = [
            ['name' => 'Ahmad Saputra', 'email' => 'user1@trimulyo.id'],
            ['name' => 'Siti Rahma', 'email' => 'user2@trimulyo.id'],
            ['name' => 'Budi Santoso', 'email' => 'user3@trimulyo.id'],
            ['name' => 'Dewi Lestari', 'email' => 'user4@trimulyo.id'],
            ['name' => 'Rizki Pratama', 'email' => 'user5@trimulyo.id'],
            ['name' => 'Maya Pertiwi', 'email' => 'user6@trimulyo.id'],
            ['name' => 'Eko Nugroho', 'email' => 'user7@trimulyo.id'],
            ['name' => 'Rina Kurnia', 'email' => 'user8@trimulyo.id'],
            ['name' => 'Fajar Hidayat', 'email' => 'user9@trimulyo.id'],
            ['name' => 'Nadia Putri', 'email' => 'user10@trimulyo.id'],
        ];

        foreach ($users as $index => $u) {
            $gender = $this->guessGender($u['name']);
            $avatar = $this->pickAvatar($gender, $index, $menAvatars, $womenAvatars);
            $communityId = !empty($communities) ? $communities[$index % count($communities)] : null;

            User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => Hash::make('password'),
                    'role' => 'member',
                    'community_id' => $communityId,
                    'avatar' => $avatar,
                ]
            );
        }
    }

    protected function collectAvatars(string $gender): array
    {
        $dir = public_path("img/avatar/{$gender}");
        if (!File::exists($dir)) {
            return [];
        }
        $files = collect(File::files($dir))
            ->filter(fn($f) => in_array(strtolower($f->getExtension()), ['jpg','jpeg','png','webp']))
            ->sortBy(fn($f) => $f->getFilename())
            ->values()
            ->all();
        return array_map(fn($f) => url('img/avatar/'.$gender.'/'.$f->getFilename()), $files);
    }

    protected function guessGender(string $name): string
    {
        $first = Str::of($name)->explode(' ')->first();
        $female = ['Siti','Dewi','Maya','Rina','Nadia','Wati','Novi','Putri','Aulia','Sari','Fina','Citra','Lestari','Rahma'];
        return in_array($first, $female) ? 'female' : 'male';
    }

    protected function pickAvatar(string $gender, int $index, array $men, array $women): string
    {
        if ($gender === 'female' && count($women) > 0) {
            return $women[$index % count($women)];
        }
        if ($gender === 'male' && count($men) > 0) {
            return $men[$index % count($men)];
        }
        // Fallback ringan (tanpa pemotongan): gunakan aset lokal umum
        return $gender === 'female'
            ? url('trimulyo.webp')
            : url('logo.webp');
    }
}
