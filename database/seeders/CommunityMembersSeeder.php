<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Community;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class CommunityMembersSeeder extends Seeder
{
    public function run(): void
    {
        $menAvatars = $this->collectAvatars('men');
        $womenAvatars = $this->collectAvatars('women');

        $adminPositions = ['Sekretaris', 'Bendahara'];
        $memberNames = [
            'Suyatno', 'Wati Handayani', 'Gilang Saputra', 'Novi Lestari', 'Arif Hidayat',
            'Putri Andini', 'Damar Prasetyo', 'Aulia Rahman', 'Citra Wulandari', 'Yoga Pradana',
            'Sari Puspita', 'Bima Kurnia', 'Nadia Salsabila', 'Rifqi Maulana', 'Fina Nuraini',
        ];

        $communities = Community::all();
        $memberIndex = 0;

        foreach ($communities as $community) {
            $slug = Str::slug($community->name);

            // Leader (default male avatar)
            $leaderEmail = "ketua.{$slug}@trimulyo.id";
            User::updateOrCreate(
                ['email' => $leaderEmail],
                [
                    'name' => "Ketua {$community->name}",
                    'password' => Hash::make('password'),
                    'role' => 'community_admin',
                    'community_id' => $community->id,
                    'position' => 'Ketua',
                    'avatar' => $this->pickAvatar('male', 0, $menAvatars, $womenAvatars),
                ]
            );

            // Other admins
            foreach ($adminPositions as $i => $pos) {
                $email = "{$pos}.{$slug}@trimulyo.id";
                User::updateOrCreate(
                    ['email' => Str::lower($email)],
                    [
                        'name' => "{$pos} {$community->name}",
                        'password' => Hash::make('password'),
                        'role' => 'community_admin',
                        'community_id' => $community->id,
                        'position' => $pos,
                        'avatar' => $this->pickAvatar($pos === 'Sekretaris' ? 'female' : 'male', $i + 1, $menAvatars, $womenAvatars),
                    ]
                );
            }

            // Members
            for ($j = 0; $j < 8; $j++) {
                $name = $memberNames[$memberIndex % count($memberNames)];
                $email = Str::slug($name, '.') . ".{$slug}@trimulyo.id";
                User::updateOrCreate(
                    ['email' => Str::lower($email)],
                    [
                        'name' => $name,
                        'password' => Hash::make('password'),
                        'role' => 'member',
                        'community_id' => $community->id,
                        'position' => null,
                        'avatar' => $this->pickAvatar($this->guessGender($name), $j + 2, $menAvatars, $womenAvatars),
                    ]
                );
                $memberIndex++;
            }

            $leader = User::where('community_id', $community->id)
                ->where('position', 'Ketua')
                ->first();

            if ($leader) {
                $phone = $community->contact_phone;

                if (!$phone && !empty($community->contact)) {
                    if (preg_match('/(08[0-9\-\s]+)/', $community->contact, $matches)) {
                        $phone = trim($matches[1]);
                    }
                }

                $community->update([
                    'contact_user_id' => $leader->id,
                    'contact_phone' => $phone,
                ]);
            }
        }

        $community77 = Community::find(77);
        if ($community77) {
            $gardaMembers = [
                'Andi Garda',
                'Rina Digital',
                'Bagus Siskamling',
                'Lia IoT',
                'Dika Kamera',
                'Salsa Trimulyo',
            ];

            foreach ($gardaMembers as $name) {
                $email = Str::slug($name, '.') . '.komunitas77@trimulyo.id';
                User::updateOrCreate(
                    ['email' => Str::lower($email)],
                    [
                        'name' => $name,
                        'password' => Hash::make('password'),
                        'role' => 'member',
                        'community_id' => $community77->id,
                        'position' => null,
                        'avatar' => $this->pickAvatar($this->guessGender($name), 5, $menAvatars, $womenAvatars),
                    ]
                );
            }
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
        return $gender === 'female'
            ? url('trimulyo.webp')
            : url('logo.webp');
    }
}
