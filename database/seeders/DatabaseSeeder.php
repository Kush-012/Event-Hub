<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Event;
use App\Models\Booking;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Create Organisers ───────────────────────────────────────────

        $organiser1 = User::create([
            'name'     => 'Sarah Mitchell',
            'email'    => 'organiser@eventhub.com',
            'password' => 'password',
            'role'     => 'organiser',
        ]);

        $organiser2 = User::create([
            'name'     => 'James Rodriguez',
            'email'    => 'james@eventhub.com',
            'password' => 'password',
            'role'     => 'organiser',
        ]);

        // ─── Create Attendees ────────────────────────────────────────────

        $attendee1 = User::create([
            'name'     => 'Alice Cooper',
            'email'    => 'attendee@eventhub.com',
            'password' => 'password',
            'role'     => 'attendee',
        ]);

        $attendee2 = User::create([
            'name'     => 'Bob Williams',
            'email'    => 'bob@eventhub.com',
            'password' => 'password',
            'role'     => 'attendee',
        ]);

        $attendee3 = User::create([
            'name'     => 'Clara Dawson',
            'email'    => 'clara@eventhub.com',
            'password' => 'password',
            'role'     => 'attendee',
        ]);

        $attendee4 = User::create([
            'name'     => 'Daniel Nguyen',
            'email'    => 'daniel@eventhub.com',
            'password' => 'password',
            'role'     => 'attendee',
        ]);

        $attendee5 = User::create([
            'name'     => 'Emily Parker',
            'email'    => 'emily@eventhub.com',
            'password' => 'password',
            'role'     => 'attendee',
        ]);

        // ─── Create Events ──────────────────────────────────────────────

        $events = [
            [
                'organiser_id'   => $organiser1->id,
                'title'          => 'AI & Machine Learning Summit 2025',
                'description'    => 'Join the leading minds in artificial intelligence for a full-day summit covering the latest breakthroughs in deep learning, natural language processing, computer vision, and responsible AI. Featuring keynotes from Google DeepMind, OpenAI, and Meta AI Research. Network with 500+ professionals, participate in hands-on workshops, and explore the future of intelligent systems. This event includes lunch, refreshments, and exclusive access to the AI demo showcase.',
                'category'       => 'technology',
                'event_type'     => 'hybrid',
                'venue'          => 'San Francisco Convention Center, 747 Howard St, SF, CA',
                'event_date'     => Carbon::now()->addDays(15)->setTime(9, 0),
                'total_seats'    => 500,
                'available_seats'=> 487,
                'price'          => 149.99,
            ],
            [
                'organiser_id'   => $organiser1->id,
                'title'          => 'Startup Founders Networking Mixer',
                'description'    => 'An evening of high-energy networking designed exclusively for startup founders, VCs, and angel investors. Enjoy craft cocktails, artisan appetizers, and meaningful conversations in a curated environment. Past attendees have raised over $50M in funding from connections made at this event. The evening features a 5-minute pitch competition with $10K in prizes.',
                'category'       => 'business',
                'event_type'     => 'in-person',
                'venue'          => 'WeWork Rooftop, 1460 Broadway, New York, NY',
                'event_date'     => Carbon::now()->addDays(7)->setTime(18, 30),
                'total_seats'    => 120,
                'available_seats'=> 115,
                'price'          => 35.00,
            ],
            [
                'organiser_id'   => $organiser1->id,
                'title'          => 'Jazz Under the Stars',
                'description'    => 'Experience the magic of live jazz in an open-air rooftop setting with panoramic city views. Featuring the Grammy-nominated Marcus Turner Quartet and special guest vocalist Lisa Chen. The evening includes complimentary wine tasting from three local vineyards, gourmet cheese pairings, and a dessert bar. Come early for the pre-show acoustic session.',
                'category'       => 'music',
                'event_type'     => 'in-person',
                'venue'          => 'Skyline Rooftop Garden, 200 Park Ave, Chicago, IL',
                'event_date'     => Carbon::now()->addDays(21)->setTime(20, 0),
                'total_seats'    => 200,
                'available_seats'=> 193,
                'price'          => 75.00,
            ],
            [
                'organiser_id'   => $organiser2->id,
                'title'          => 'Full-Stack Web Development Bootcamp',
                'description'    => 'An intensive 8-hour online bootcamp covering modern full-stack development with React 19, Next.js 15, Node.js, and PostgreSQL. Build a complete SaaS application from scratch with authentication, payments, and deployment. Includes lifetime access to recorded sessions, a GitHub starter template, and a 30-day Discord community membership for Q&A.',
                'category'       => 'education',
                'event_type'     => 'online',
                'venue'          => null,
                'event_date'     => Carbon::now()->addDays(10)->setTime(10, 0),
                'total_seats'    => 1000,
                'available_seats'=> 982,
                'price'          => 29.99,
            ],
            [
                'organiser_id'   => $organiser2->id,
                'title'          => 'Marathon Training Workshop',
                'description'    => 'A comprehensive workshop for aspiring marathon runners, led by Olympic coach David Park and sports nutritionist Dr. Amy Chen. Learn proper running form, injury prevention, nutrition strategies, and mental conditioning techniques. Includes a personalized 16-week training plan, pace band calculator, and access to the community Strava group.',
                'category'       => 'sports',
                'event_type'     => 'in-person',
                'venue'          => 'Central Park South, Entrance at 59th St, New York, NY',
                'event_date'     => Carbon::now()->addDays(30)->setTime(7, 0),
                'total_seats'    => 80,
                'available_seats'=> 72,
                'price'          => 45.00,
            ],
            [
                'organiser_id'   => $organiser2->id,
                'title'          => 'Plant-Based Cooking Masterclass',
                'description'    => 'Learn to create stunning plant-based dishes with Michelin-starred Chef Yuki Tanaka. This hands-on masterclass covers five complete courses: appetizers, soups, mains, desserts, and craft beverages. All ingredients and tools are provided. Take home a recipe booklet with 20 exclusive recipes. Perfect for beginners and experienced cooks alike.',
                'category'       => 'food',
                'event_type'     => 'in-person',
                'venue'          => 'Culinary Arts Institute, 412 Olive St, Los Angeles, CA',
                'event_date'     => Carbon::now()->addDays(14)->setTime(11, 0),
                'total_seats'    => 40,
                'available_seats'=> 33,
                'price'          => 89.00,
            ],
            [
                'organiser_id'   => $organiser1->id,
                'title'          => 'Digital Art & NFT Exhibition',
                'description'    => 'Explore the intersection of traditional art and blockchain technology at this immersive exhibition. Featuring 50+ digital artists, live minting demonstrations, panel discussions on the future of digital ownership, and interactive AR installations. Free refreshments and guided tours available throughout the day.',
                'category'       => 'art',
                'event_type'     => 'hybrid',
                'venue'          => 'Modern Art Gallery, 333 W Wacker Dr, Chicago, IL',
                'event_date'     => Carbon::now()->addDays(25)->setTime(12, 0),
                'total_seats'    => 300,
                'available_seats'=> 288,
                'price'          => 0.00,
            ],
            [
                'organiser_id'   => $organiser2->id,
                'title'          => 'Mental Health & Wellness Retreat',
                'description'    => 'A full-day wellness retreat focused on stress management, mindfulness, and emotional resilience. Guided meditation sessions, yoga classes, breathing workshops, and one-on-one consultations with licensed therapists. Enjoy a healthy organic lunch, herbal tea ceremony, and a sound healing session. Leave with practical tools for daily well-being.',
                'category'       => 'health',
                'event_type'     => 'in-person',
                'venue'          => 'Serenity Wellness Center, 88 Peaceful Lane, Austin, TX',
                'event_date'     => Carbon::now()->addDays(18)->setTime(8, 0),
                'total_seats'    => 60,
                'available_seats'=> 52,
                'price'          => 120.00,
            ],
            [
                'organiser_id'   => $organiser1->id,
                'title'          => 'DevOps & Cloud Architecture Conference',
                'description'    => 'The premier online conference for DevOps engineers, SREs, and cloud architects. Deep-dive into Kubernetes, Terraform, AWS/GCP/Azure best practices, CI/CD pipelines, and observability. Featuring 20+ speakers from Netflix, Spotify, Uber, and Datadog. Includes virtual networking rooms, a swag box shipped to your door, and certification exam vouchers.',
                'category'       => 'technology',
                'event_type'     => 'online',
                'venue'          => null,
                'event_date'     => Carbon::now()->addDays(12)->setTime(9, 0),
                'total_seats'    => 2000,
                'available_seats'=> 1847,
                'price'          => 0.00,
            ],
            [
                'organiser_id'   => $organiser2->id,
                'title'          => 'Entrepreneurship Masterclass: From Idea to IPO',
                'description'    => 'A comprehensive masterclass led by serial entrepreneur and Y Combinator alumnus Mark Chen. Learn how to validate your idea, build an MVP, raise seed funding, scale your team, and navigate the path to IPO. Real case studies from companies that grew from zero to billion-dollar valuations. Q&A session and networking lunch included.',
                'category'       => 'business',
                'event_type'     => 'in-person',
                'venue'          => 'Stanford Graduate School of Business, 655 Knight Way, CA',
                'event_date'     => Carbon::now()->addDays(35)->setTime(9, 30),
                'total_seats'    => 150,
                'available_seats'=> 142,
                'price'          => 199.00,
            ],
        ];

        $createdEvents = [];
        foreach ($events as $eventData) {
            $createdEvents[] = Event::create($eventData);
        }

        // ─── Create Bookings ─────────────────────────────────────────────

        $attendees = [$attendee1, $attendee2, $attendee3, $attendee4, $attendee5];

        // AI Summit bookings
        foreach ([$attendee1, $attendee2, $attendee3] as $attendee) {
            Booking::create([
                'user_id'        => $attendee->id,
                'event_id'       => $createdEvents[0]->id,
                'booking_status' => 'confirmed',
                'booked_at'      => Carbon::now()->subDays(rand(1, 5)),
            ]);
        }

        // Networking Mixer bookings
        foreach ([$attendee1, $attendee4, $attendee5] as $attendee) {
            Booking::create([
                'user_id'        => $attendee->id,
                'event_id'       => $createdEvents[1]->id,
                'booking_status' => 'confirmed',
                'booked_at'      => Carbon::now()->subDays(rand(1, 3)),
            ]);
        }

        // Jazz Night bookings
        foreach ([$attendee2, $attendee3, $attendee5] as $attendee) {
            Booking::create([
                'user_id'        => $attendee->id,
                'event_id'       => $createdEvents[2]->id,
                'booking_status' => 'confirmed',
                'booked_at'      => Carbon::now()->subDays(rand(1, 7)),
            ]);
        }

        // Bootcamp bookings
        foreach ([$attendee1, $attendee2, $attendee4] as $attendee) {
            Booking::create([
                'user_id'        => $attendee->id,
                'event_id'       => $createdEvents[3]->id,
                'booking_status' => 'confirmed',
                'booked_at'      => Carbon::now()->subDays(rand(1, 4)),
            ]);
        }

        // Marathon bookings
        foreach ([$attendee3, $attendee4, $attendee5] as $attendee) {
            Booking::create([
                'user_id'        => $attendee->id,
                'event_id'       => $createdEvents[4]->id,
                'booking_status' => 'confirmed',
                'booked_at'      => Carbon::now()->subDays(rand(1, 6)),
            ]);
        }

        // Cooking class — one cancelled
        Booking::create([
            'user_id'        => $attendee1->id,
            'event_id'       => $createdEvents[5]->id,
            'booking_status' => 'confirmed',
            'booked_at'      => Carbon::now()->subDays(3),
        ]);
        Booking::create([
            'user_id'        => $attendee2->id,
            'event_id'       => $createdEvents[5]->id,
            'booking_status' => 'cancelled',
            'booked_at'      => Carbon::now()->subDays(5),
        ]);

        // Art exhibition bookings (free event)
        foreach ([$attendee1, $attendee3, $attendee4, $attendee5] as $attendee) {
            Booking::create([
                'user_id'        => $attendee->id,
                'event_id'       => $createdEvents[6]->id,
                'booking_status' => 'confirmed',
                'booked_at'      => Carbon::now()->subDays(rand(1, 4)),
            ]);
        }

        // Wellness retreat bookings
        Booking::create([
            'user_id'        => $attendee2->id,
            'event_id'       => $createdEvents[7]->id,
            'booking_status' => 'confirmed',
            'booked_at'      => Carbon::now()->subDays(2),
        ]);
        Booking::create([
            'user_id'        => $attendee5->id,
            'event_id'       => $createdEvents[7]->id,
            'booking_status' => 'pending',
            'booked_at'      => Carbon::now()->subHours(6),
        ]);

        // DevOps Conference bookings
        foreach ($attendees as $attendee) {
            Booking::create([
                'user_id'        => $attendee->id,
                'event_id'       => $createdEvents[8]->id,
                'booking_status' => 'confirmed',
                'booked_at'      => Carbon::now()->subDays(rand(1, 8)),
            ]);
        }

        // Entrepreneurship Masterclass
        Booking::create([
            'user_id'        => $attendee1->id,
            'event_id'       => $createdEvents[9]->id,
            'booking_status' => 'confirmed',
            'booked_at'      => Carbon::now()->subDays(1),
        ]);

        $this->command->info('✅ Seeded: 2 organisers, 5 attendees, 10 events, 30+ bookings');
    }
}
