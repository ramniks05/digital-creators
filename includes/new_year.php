<?php
declare(strict_types=1);

/**
 * New Year celebration window (Asia/Kolkata). Adjust dates each season.
 *
 * @return array{active:bool,target_iso:string,year:string,phase:string}
 */
function dc_new_year_state(): array
{
    $tz = new DateTimeZone('Asia/Kolkata');
    $now = new DateTimeImmutable('now', $tz);
    $start = new DateTimeImmutable('2026-12-15 00:00:00', $tz);
    $end = new DateTimeImmutable('2027-01-08 23:59:59', $tz);
    $target = new DateTimeImmutable('2027-01-01 00:00:00', $tz);

    $active = $now >= $start && $now <= $end;
    $phase = $now < $target ? 'countdown' : 'celebrate';

    return [
        'active' => $active,
        'target_iso' => $target->format(DateTimeInterface::ATOM),
        'year' => '2027',
        'phase' => $phase,
    ];
}

function dc_new_year_show_widget(): bool
{
    return dc_new_year_state()['active'];
}