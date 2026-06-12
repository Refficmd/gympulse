<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        // Map slug kategori ke id — aman dari hardcoded id
        $cat = Category::pluck('id', 'slug');

        $articles = [

            // ── Fitness ─────────────────────────────────────────────
            [
                'category_id'      => $cat['fitness'],
                'title'            => 'The Ultimate Guide to Building Muscle Mass',
                'slug'             => 'ultimate-guide-building-muscle-mass',
                'content'          => '<p>Building muscle mass requires three pillars working in sync: <strong>progressive overload</strong>, optimal nutrition, and adequate recovery.</p>
<h2>Progressive Overload</h2>
<p>Gradually increase the weight, reps, or training volume over time. Your muscles adapt to stress — they must be continually challenged to grow. Track your lifts every session and aim to beat your previous performance at least once a week.</p>
<h2>Nutrition for Growth</h2>
<p>To build muscle you need a caloric surplus of 300–500 kcal above maintenance. Protein intake should be 1.6–2.2 g per kg of bodyweight. Prioritize whole foods: chicken, eggs, rice, oats, and vegetables form the backbone of any solid muscle-building diet.</p>
<h2>Recovery is Non-Negotiable</h2>
<p>Muscles grow during rest, not during training. Aim for 7–9 hours of sleep and allow 48–72 hours before training the same muscle group again. Chronic under-recovery is the #1 reason most beginners plateau.</p>',
                'author'           => 'Coach Marcus Riley',
                'meta_title'       => 'Ultimate Muscle Building Guide | GymPulse',
                'meta_description' => 'Science-backed methods to build muscle mass effectively with progressive overload, nutrition, and recovery.',
                'views'            => 1247,
                'is_featured'      => true,
                'published_at'     => now()->subDays(2),
            ],

            [
                'category_id'      => $cat['fitness'],
                'title'            => 'The 5 Best Compound Movements for Full-Body Strength',
                'slug'             => 'best-compound-movements-full-body-strength',
                'content'          => '<p>Compound movements recruit multiple muscle groups simultaneously, delivering the highest return on training time. These five exercises should anchor every serious program.</p>
<h2>1. Barbell Squat</h2>
<p>The king of lower-body exercises. Targets quads, hamstrings, glutes, and the entire posterior chain. Focus on depth and bracing your core.</p>
<h2>2. Deadlift</h2>
<p>Unmatched for total-body muscle recruitment. Builds a thick back, powerful hips, and grip strength simultaneously.</p>
<h2>3. Bench Press</h2>
<p>The primary upper-body push. Develops the chest, anterior deltoids, and triceps. Use a controlled eccentric for maximum hypertrophy.</p>
<h2>4. Overhead Press</h2>
<p>Builds shoulder width and stability. The strict press also challenges the core and upper back far more than machines.</p>
<h2>5. Barbell Row</h2>
<p>Balances all the pressing volume. Targets lats, rhomboids, and rear deltoids — essential for posture and injury prevention.</p>',
                'author'           => 'Coach Jake Thompson',
                'meta_title'       => '5 Best Compound Movements | GymPulse',
                'meta_description' => 'Master these five compound lifts to build full-body strength and muscle efficiently.',
                'views'            => 874,
                'is_featured'      => false,
                'published_at'     => now()->subDays(5),
            ],

            // ── Nutrition ───────────────────────────────────────────
            [
                'category_id'      => $cat['nutrition'],
                'title'            => 'High-Protein Meal Prep: 7-Day Plan for Serious Athletes',
                'slug'             => 'high-protein-meal-prep-7-day-plan',
                'content'          => '<p>Meal prepping is the secret weapon of every elite athlete. When healthy food is ready to eat, you eliminate decision fatigue and guarantee you hit your macros every single day.</p>
<h2>Why Meal Prep Matters</h2>
<p>Consistency is the foundation of athletic progress. A missed meal is a missed opportunity for recovery and growth. Preparing food in bulk — typically 2–3 times per week — takes under 2 hours and pays dividends all week long.</p>
<h2>The 7-Day Framework</h2>
<p>This plan delivers approximately 180 g of protein per day for an 80 kg athlete in a muscle-building phase. Each day rotates protein sources (chicken, beef, fish, eggs) to avoid palate fatigue and ensure a complete amino acid profile.</p>
<h2>Key Meals</h2>
<p><strong>Breakfast:</strong> 4 whole eggs + 100 g oats + banana. <strong>Lunch:</strong> 200 g grilled chicken + 150 g rice + broccoli. <strong>Dinner:</strong> 200 g salmon + sweet potato + mixed greens. <strong>Snack:</strong> Greek yoghurt + mixed nuts.</p>',
                'author'           => 'Dr. Sarah Chen, RD',
                'meta_title'       => 'High-Protein 7-Day Meal Prep Plan | GymPulse',
                'meta_description' => 'A practical 7-day high-protein meal prep plan delivering 180g protein daily for athletes.',
                'views'            => 892,
                'is_featured'      => true,
                'published_at'     => now()->subDays(4),
            ],

            [
                'category_id'      => $cat['nutrition'],
                'title'            => 'Carbohydrate Timing: When to Eat Carbs for Maximum Performance',
                'slug'             => 'carbohydrate-timing-maximum-performance',
                'content'          => '<p>Carbohydrates are the body\'s preferred fuel source for high-intensity exercise. Timing your carb intake around training dramatically impacts energy levels and recovery speed.</p>
<h2>Pre-Workout Carbs</h2>
<p>Consume 30–60 g of slow-digesting carbs 60–90 minutes before training. Oats, sweet potato, and whole-grain bread are ideal. This tops up muscle glycogen without causing an insulin spike that could blunt fat mobilisation.</p>
<h2>Intra-Workout</h2>
<p>For sessions exceeding 75 minutes, 30–60 g of fast carbs (banana, sports drink) during training maintains performance and delays fatigue.</p>
<h2>Post-Workout</h2>
<p>The 30–60 minute post-exercise window is when muscles are most receptive to glycogen replenishment. Combine 50–80 g of fast carbs with 30–40 g of protein for accelerated recovery.</p>',
                'author'           => 'Dr. Sarah Chen, RD',
                'meta_title'       => 'Carb Timing for Performance | GymPulse',
                'meta_description' => 'Learn when to eat carbohydrates around training to maximise performance and speed up recovery.',
                'views'            => 631,
                'is_featured'      => false,
                'published_at'     => now()->subDays(9),
            ],

            // ── Bodybuilding ─────────────────────────────────────────
            [
                'category_id'      => $cat['bodybuilding'],
                'title'            => 'Chest Day Mastery: Science-Based Program for Maximum Growth',
                'slug'             => 'chest-day-mastery-science-based-program',
                'content'          => '<p>A well-developed chest is often considered the hallmark of a serious bodybuilder. Yet most trainees plateau early due to inefficient programming. This guide applies sports science to maximise chest hypertrophy.</p>
<h2>Anatomy First</h2>
<p>The pectoralis major has two heads: clavicular (upper) and sternal (lower). Complete chest development requires targeting both. The pectoralis minor sits beneath and assists with shoulder blade protraction.</p>
<h2>The Program</h2>
<p><strong>A1 — Incline Barbell Press:</strong> 4 × 6–8 (heavy compound, 120 s rest)<br>
<strong>A2 — Flat Dumbbell Press:</strong> 3 × 10–12 (90 s rest)<br>
<strong>B1 — Cable Fly (low to high):</strong> 3 × 15–20 (60 s rest)<br>
<strong>B2 — Weighted Dip:</strong> 3 × failure (90 s rest)</p>
<h2>Key Principles</h2>
<p>Control the eccentric (lowering) phase to 3–4 seconds. Achieve a full stretch at the bottom of each rep. Squeeze at peak contraction. Progressive overload every 1–2 weeks is non-negotiable.</p>',
                'author'           => 'Coach Jake Thompson',
                'meta_title'       => 'Chest Day Science-Based Program | GymPulse',
                'meta_description' => 'A science-backed chest program using progressive overload and full range of motion for maximum hypertrophy.',
                'views'            => 654,
                'is_featured'      => false,
                'published_at'     => now()->subDays(6),
            ],

            // ── Weight Loss ──────────────────────────────────────────
            [
                'category_id'      => $cat['weight-loss'],
                'title'            => 'Cut 10 kg in 12 Weeks: Fat Loss Without Losing Muscle',
                'slug'             => 'cut-10kg-12-weeks-fat-loss-without-muscle-loss',
                'content'          => '<p>Losing fat while preserving muscle — body recomposition — is the holy grail of fitness. This protocol, used by competitive athletes during contest prep, will help you achieve a lean physique without sacrificing hard-earned muscle.</p>
<h2>The Caloric Deficit Strategy</h2>
<p>A moderate deficit of 400–600 kcal per day is optimal for fat loss while maintaining muscle mass. An overly aggressive cut accelerates muscle catabolism and triggers metabolic adaptation, slowing progress over time.</p>
<h2>Training During a Cut</h2>
<p>Maintain your strength training frequency and intensity. Heavy compound lifts signal your body to retain muscle even in a caloric deficit. Add 3–4 sessions of moderate-intensity cardio per week (30–45 min) to increase the deficit without compromising recovery.</p>
<h2>Protein is Your Best Friend</h2>
<p>Increase protein to 2.2–2.6 g per kg of bodyweight during a cut. Higher protein intake preserves lean mass, increases satiety, and has a higher thermic effect than carbs or fats — meaning you burn more calories just digesting it.</p>',
                'author'           => 'Coach Marcus Riley',
                'meta_title'       => 'Lose 10kg in 12 Weeks — Fat Loss Guide | GymPulse',
                'meta_description' => 'Evidence-based 12-week fat loss protocol to cut body fat while preserving muscle mass.',
                'views'            => 1891,
                'is_featured'      => true,
                'published_at'     => now()->subDays(8),
            ],

            // ── Healthy Lifestyle ─────────────────────────────────────
            [
                'category_id'      => $cat['healthy-lifestyle'],
                'title'            => 'Sleep Optimisation for Athletes: How to Recover 2× Faster',
                'slug'             => 'sleep-optimisation-athletes-recover-faster',
                'content'          => '<p>Sleep is the most underrated performance enhancer available to any athlete. While supplements and training programs attract all the attention, optimising your sleep may be the single biggest lever for athletic development.</p>
<h2>The Science of Sleep & Recovery</h2>
<p>During deep sleep (stages 3–4), the body releases approximately 70% of its daily growth hormone. This is when muscle repair, protein synthesis, and neural recovery occur at their highest rates. Shortchanging sleep means shortchanging your gains — full stop.</p>
<h2>Practical Sleep Protocols</h2>
<p>Maintain consistent sleep and wake times seven days a week. Keep your bedroom at 18–19 °C — core body temperature must drop to initiate deep sleep. Eliminate blue light (screens) at least 90 minutes before bed. Consider 400 mg of magnesium glycinate 30 minutes before sleep to improve sleep quality and duration.</p>
<h2>Napping Strategically</h2>
<p>A 20-minute nap taken 6–8 hours after waking restores alertness without interfering with night-time sleep. Elite athletes in high training-volume phases often nap daily as part of their recovery protocol.</p>',
                'author'           => 'Dr. Amanda Foster',
                'meta_title'       => 'Sleep Optimisation for Athletes | GymPulse',
                'meta_description' => 'Learn how to optimise sleep quality and duration to double your athletic recovery rate.',
                'views'            => 743,
                'is_featured'      => false,
                'published_at'     => now()->subDays(10),
            ],

            // ── Supplements ──────────────────────────────────────────
            [
                'category_id'      => $cat['supplements'],
                'title'            => 'Creatine Monohydrate: The Complete Evidence-Based Guide',
                'slug'             => 'creatine-monohydrate-complete-evidence-based-guide',
                'content'          => '<p>Creatine monohydrate is the most extensively researched ergogenic supplement in sports science history. Hundreds of peer-reviewed studies confirm both its safety and efficacy — it stands alone as the most proven performance-enhancing supplement legally available.</p>
<h2>How Creatine Works</h2>
<p>Creatine increases phosphocreatine stores in skeletal muscle, enabling faster ATP regeneration during high-intensity efforts. This translates directly to more reps, heavier lifts, and faster sprint times — all of which compound into superior training adaptations over months of consistent use.</p>
<h2>Dosing Protocol</h2>
<p>The simplest approach: <strong>3–5 g daily, taken consistently at any time of day</strong>. No loading phase is required — saturation is achieved within 3–4 weeks at this dose. Taking creatine with a carbohydrate source (e.g., fruit juice) may slightly enhance uptake via the insulin response.</p>
<h2>Who Benefits Most</h2>
<p>Athletes in sports with repeated high-intensity efforts (weightlifting, sprinting, team sports) see the largest absolute gains. Vegetarians and vegans typically experience a more pronounced response due to lower baseline muscle creatine from their diet.</p>',
                'author'           => 'Dr. Sarah Chen, RD',
                'meta_title'       => 'Creatine Monohydrate Complete Guide | GymPulse',
                'meta_description' => 'Everything you need to know about creatine monohydrate — how it works, dosing, and who benefits most.',
                'views'            => 1102,
                'is_featured'      => false,
                'published_at'     => now()->subDays(12),
            ],
        ];

        foreach ($articles as $data) {
            Article::firstOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
    }
}
