<?php
namespace App\Enums;

enum HoursPlayedEnum: string
{
    case Under100   = 'under_100';
    case H100_500   = '100_500';
    case H500_1000  = '500_1000';
    case H1000_2000 = '1000_2000';
    case H2000_3000 = '2000_3000';
    case H3000_4000 = '3000_4000';
    case H4000_5000 = '4000_5000';
    case H5000_6000 = '5000_6000';
    case H6000_7000 = '6000_7000';
    case H7000_8000 = '7000_8000';
    case H8000_9000 = '8000_9000';
    case H9000_10000 = '9000_10000';
    case H10000_15000 = '10000_15000';
    case H15000_20000 = '15000_20000';
    case H20000Plus = '20000_plus';

    public function label(): string
    {
        return match($this) {
            self::Under100     => 'Under 100 hours',
            self::H100_500     => '100 – 500 hours',
            self::H500_1000    => '500 – 1,000 hours',
            self::H1000_2000   => '1,000 – 2,000 hours',
            self::H2000_3000   => '2,000 – 3,000 hours',
            self::H3000_4000   => '3,000 – 4,000 hours',
            self::H4000_5000   => '4,000 – 5,000 hours',
            self::H5000_6000   => '5,000 – 6,000 hours',
            self::H6000_7000   => '6,000 – 7,000 hours',
            self::H7000_8000   => '7,000 – 8,000 hours',
            self::H8000_9000   => '8,000 – 9,000 hours',
            self::H9000_10000  => '9,000 – 10,000 hours',
            self::H10000_15000 => '10,000 – 15,000 hours',
            self::H15000_20000 => '15,000 – 20,000 hours',
            self::H20000Plus   => '20,000+ hours',
        };
    }
}