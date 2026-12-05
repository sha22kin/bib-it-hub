<?php

namespace App\Support;

use App\Models\Product;
use App\Models\Service;

/**
 * True numbers counted from the site itself (products, services, ERP modules, technologies).
 * Used for the counters when no custom numbers are entered in Admin → Page content.
 */
class SiteFacts
{
    /** Technologies shown in the "Technologies We Work With" row. */
    public const TECHNOLOGIES = [
        'tech-2' => 'Laravel', 'tech-5' => 'PHP', 'tech-3' => 'React', 'tech-4' => 'Vue.js', 'tech-9' => 'Flutter',
        'tech-6' => 'Node.js', 'tech-7' => 'WordPress', 'tech-8' => 'Python', 'tech-10' => 'Android',
    ];

    /** @return list<array{top: string, number: string, suffix: string, label: string, icon: string}> */
    public static function all(): array
    {
        return once(function () {
            $erp = Product::spotlight();
            $facts = [
                ['top' => 'Ready-made', 'number' => (string) Product::active()->count(), 'suffix' => '', 'label' => 'Software Products', 'icon' => 'fa-cubes'],
                ['top' => 'Complete', 'number' => (string) Service::active()->count(), 'suffix' => '', 'label' => 'IT Services', 'icon' => 'fa-layer-group'],
            ];
            if ($erp && $modules = count($erp->modules ?? [])) {
                $facts[] = ['top' => 'Built-in', 'number' => (string) $modules, 'suffix' => '', 'label' => $erp->name.' Modules', 'icon' => 'fa-tshirt'];
            }
            $facts[] = ['top' => 'Modern', 'number' => (string) count(self::TECHNOLOGIES), 'suffix' => '+', 'label' => 'Technologies', 'icon' => 'fa-code'];

            return array_values(array_filter($facts, fn ($f) => $f['number'] !== '0'));
        });
    }
}
