<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Ard_model::class, function (Faker\Generator $faker) {
    $adminName = $faker->randomElement(['Demo', 'Lab', 'Office', 'Studio']) . '-MacBook';

    return [
        'text1' => $faker->optional(0.7, '')->randomElement(['Edit Bay 1', 'Studio A', 'Remote', 'Loaner']),
        'text2' => $faker->optional(0.5, '')->randomElement(['Dept: Ops', 'Dept: Edit', 'Dept: IT']),
        'text3' => $faker->optional(0.4, '')->randomElement(['Building A', 'Floor 2', 'Rack 3', 'Room 101']),
        'text4' => $faker->optional(0.3, '')->numerify('Asset-####'),
        'console_allows_remote' => $faker->randomElement(['True', 'False']),
        'load_menu_extra' => $faker->randomElement(['True', 'False']),
        'screensharing_request_permission' => $faker->randomElement(['True', 'False']),
        'vnc_enabled' => $faker->randomElement(['True', 'False']),
        'allow_all_local_users' => $faker->randomElement(['True', 'False']),
        'directory_login' => $faker->randomElement(['True', 'False']),
        'admin_machines' => $adminName,
        'administrators' => json_encode([
            [
                'ComputerName' => $adminName,
                'HasLatestReportingInfo' => 1,
                'MAC_address' => sprintf('02:%02x:%02x:%02x:%02x:%02x', $faker->numberBetween(0,255), $faker->numberBetween(0,255), $faker->numberBetween(0,255), $faker->numberBetween(0,255), $faker->numberBetween(0,255)),
                'TaskServerID' => strtoupper($faker->bothify('????????????????')),
                'IPAddress' => '192.168.' . $faker->numberBetween(0, 10) . '.' . $faker->numberBetween(2, 250),
                'Port' => '3283',
                'LastContact' => $faker->dateTimeBetween('-1 week')->getTimestamp(),
            ],
        ]),
        'task_servers' => json_encode([
            [
                'DNSName' => 'ard.example.invalid',
                'MAC_address' => sprintf('02:%02x:%02x:%02x:%02x:%02x', $faker->numberBetween(0,255), $faker->numberBetween(0,255), $faker->numberBetween(0,255), $faker->numberBetween(0,255), $faker->numberBetween(0,255)),
                'IPAddress' => '192.168.0.10',
                'Port' => '3283',
            ],
        ]),
    ];
});
