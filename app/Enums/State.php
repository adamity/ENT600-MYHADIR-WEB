<?php

namespace App\Enums;

enum State: string
{
    case Johor = 'Johor';
    case Kedah = 'Kedah';
    case Kelantan = 'Kelantan';
    case Melaka = 'Melaka';
    case NegeriSembilan = 'Negeri Sembilan';
    case Pahang = 'Pahang';
    case Penang = 'Penang';
    case Perak = 'Perak';
    case Perlis = 'Perlis';
    case Sabah = 'Sabah';
    case Sarawak = 'Sarawak';
    case Selangor = 'Selangor';
    case Terengganu = 'Terengganu';
    case KualaLumpur = 'Kuala Lumpur';
    case Labuan = 'Labuan';
    case Putrajaya = 'Putrajaya';

    /**
     * ISO weekdays with no school. Kedah, Kelantan and Terengganu rest on Friday and Saturday.
     *
     * @return int[]
     */
    public function weekend(): array
    {
        return in_array($this, [self::Kedah, self::Kelantan, self::Terengganu]) ? [5, 6] : [6, 7];
    }

    public function schoolWeek(): string
    {
        return $this->weekend() === [5, 6] ? 'Sunday to Thursday' : 'Monday to Friday';
    }
}
