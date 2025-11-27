<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Follow;
use App\Models\Story;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin Aura',
            'username' => 'admin',
            'email' => 'admin@aura.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'bio' => 'Administrator of Aura Social Media Platform',
            'email_verified_at' => now(),
        ]);

        // Create Test Users
        $users = [
            [
                'name' => 'John Doe',
                'username' => 'johndoe',
                'email' => 'john@aura.com',
                'bio' => 'Software Developer | Tech Enthusiast | Coffee Lover ☕',
            ],
            [
                'name' => 'Jane Smith',
                'username' => 'janesmith',
                'email' => 'jane@aura.com',
                'bio' => 'Digital Artist | Designer | Creating beautiful things 🎨',
            ],
            [
                'name' => 'Mike Johnson',
                'username' => 'mikej',
                'email' => 'mike@aura.com',
                'bio' => 'Photographer | Traveler | Capturing moments 📸',
            ],
            [
                'name' => 'Sarah Williams',
                'username' => 'sarahw',
                'email' => 'sarah@aura.com',
                'bio' => 'Fitness Trainer | Health Coach | Living my best life 💪',
            ],
            [
                'name' => 'David Brown',
                'username' => 'davidb',
                'email' => 'david@aura.com',
                'bio' => 'Entrepreneur | Startup Founder | Building the future 🚀',
            ],
        ];

        $createdUsers = collect([$admin]);

        foreach ($users as $userData) {
            $user = User::create([
                'name' => $userData['name'],
                'username' => $userData['username'],
                'email' => $userData['email'],
                'password' => Hash::make('password'),
                'role' => 'user',
                'bio' => $userData['bio'],
                'email_verified_at' => now(),
            ]);
            $createdUsers->push($user);
        }

        // Create Posts
        $posts = [
            ['user_id' => 2, 'caption' => 'Just finished a new project! Feeling accomplished 💻', 'visibility' => 'public'],
            ['user_id' => 2, 'caption' => 'Coffee and code - perfect combination ☕️', 'visibility' => 'public'],
            ['user_id' => 3, 'caption' => 'New artwork! What do you think? 🎨', 'visibility' => 'public'],
            ['user_id' => 3, 'caption' => 'Working on some client designs today', 'visibility' => 'public'],
            ['user_id' => 4, 'caption' => 'Sunset in Bali 🌅', 'visibility' => 'public'],
            ['user_id' => 4, 'caption' => 'Street photography from my trip', 'visibility' => 'public'],
            ['user_id' => 5, 'caption' => 'Morning workout done! Time to crush the day 💪', 'visibility' => 'public'],
            ['user_id' => 5, 'caption' => 'Healthy meal prep for the week', 'visibility' => 'public'],
            ['user_id' => 6, 'caption' => 'Excited to announce our new product launch! 🚀', 'visibility' => 'public'],
            ['user_id' => 6, 'caption' => 'Team meeting - brainstorming new ideas', 'visibility' => 'public'],
            ['user_id' => 1, 'caption' => 'Welcome to Aura! Share your unique energy with the world ✨', 'visibility' => 'public'],
        ];

        $createdPosts = collect();
        foreach ($posts as $postData) {
            $post = Post::create($postData);
            $createdPosts->push($post);
        }

        // Create Comments
        $comments = [
            ['user_id' => 3, 'post_id' => 1, 'content' => 'Awesome work! Keep it up!'],
            ['user_id' => 4, 'post_id' => 1, 'content' => 'Looks amazing! 🔥'],
            ['user_id' => 2, 'post_id' => 3, 'content' => 'Beautiful art! Love the colors'],
            ['user_id' => 5, 'post_id' => 5, 'content' => 'Stunning view! Where is this?'],
            ['user_id' => 6, 'post_id' => 5, 'content' => 'Need to visit Bali soon!'],
            ['user_id' => 2, 'post_id' => 7, 'content' => 'Inspiring! Keep pushing 💪'],
            ['user_id' => 3, 'post_id' => 9, 'content' => 'Congratulations! Can\'t wait to see it'],
            ['user_id' => 4, 'post_id' => 9, 'content' => 'This is going to be huge!'],
        ];

        foreach ($comments as $commentData) {
            Comment::create($commentData);
        }

        // Create Likes (multiple users liking different posts)
        $likes = [
            ['user_id' => 2, 'post_id' => 3],
            ['user_id' => 2, 'post_id' => 5],
            ['user_id' => 2, 'post_id' => 7],
            ['user_id' => 3, 'post_id' => 1],
            ['user_id' => 3, 'post_id' => 5],
            ['user_id' => 3, 'post_id' => 9],
            ['user_id' => 4, 'post_id' => 1],
            ['user_id' => 4, 'post_id' => 3],
            ['user_id' => 4, 'post_id' => 7],
            ['user_id' => 5, 'post_id' => 1],
            ['user_id' => 5, 'post_id' => 5],
            ['user_id' => 5, 'post_id' => 9],
            ['user_id' => 6, 'post_id' => 3],
            ['user_id' => 6, 'post_id' => 5],
            ['user_id' => 6, 'post_id' => 7],
            ['user_id' => 1, 'post_id' => 1],
            ['user_id' => 1, 'post_id' => 3],
            ['user_id' => 1, 'post_id' => 5],
        ];

        foreach ($likes as $likeData) {
            Like::create($likeData);
        }

        // Create Follow relationships
        $follows = [
            ['follower_id' => 2, 'following_id' => 3], // John follows Jane
            ['follower_id' => 2, 'following_id' => 4], // John follows Mike
            ['follower_id' => 2, 'following_id' => 5], // John follows Sarah
            ['follower_id' => 3, 'following_id' => 2], // Jane follows John
            ['follower_id' => 3, 'following_id' => 4], // Jane follows Mike
            ['follower_id' => 4, 'following_id' => 2], // Mike follows John
            ['follower_id' => 4, 'following_id' => 3], // Mike follows Jane
            ['follower_id' => 4, 'following_id' => 5], // Mike follows Sarah
            ['follower_id' => 5, 'following_id' => 2], // Sarah follows John
            ['follower_id' => 5, 'following_id' => 6], // Sarah follows David
            ['follower_id' => 6, 'following_id' => 2], // David follows John
            ['follower_id' => 6, 'following_id' => 3], // David follows Jane
            ['follower_id' => 1, 'following_id' => 2], // Admin follows everyone
            ['follower_id' => 1, 'following_id' => 3],
            ['follower_id' => 1, 'following_id' => 4],
            ['follower_id' => 1, 'following_id' => 5],
            ['follower_id' => 1, 'following_id' => 6],
        ];

        foreach ($follows as $followData) {
            Follow::create($followData);
        }

        // Note: Stories require uploaded media and are not created by the seeder.
        $this->command->info('✅ Seeded: 6 users (1 admin, 5 regular users)');
        $this->command->info('✅ Seeded: ' . $createdPosts->count() . ' posts');
        $this->command->info('✅ Seeded: ' . count($comments) . ' comments');
        $this->command->info('✅ Seeded: ' . count($likes) . ' likes');
        $this->command->info('✅ Seeded: ' . count($follows) . ' follows');
        $this->command->info('');
        $this->command->info('🔑 Test Credentials:');
        $this->command->info('   Admin: admin@aura.com / password');
        $this->command->info('   User:  john@aura.com / password');
    }
}
