<?php
namespace App\Enums;

enum FavoriteMonumentEnum: string
{
    case LaunchSite         = 'launch_site';
    case AirfieldOnly       = 'airfield';
    case MilitaryTunnels    = 'military_tunnels';
    case WaterTreatment     = 'water_treatment';
    case PowerPlant         = 'power_plant';
    case TrainYard          = 'train_yard';
    case Excavator          = 'excavator';
    case HarborSmall        = 'harbor_small';
    case HarborLarge        = 'harbor_large';
    case OilRigSmall        = 'oil_rig_small';
    case OilRigLarge        = 'oil_rig_large';
    case Bandit             = 'bandit_camp';
    case Outpost            = 'outpost';
    case Sewer              = 'sewer_branch';
    case RadTown            = 'rad_town';
    case Satellite          = 'satellite_dish';
    case Dome               = 'dome';
    case ArcticBase         = 'arctic_research_base';
    case AbandonedCabins    = 'abandoned_cabins';
    case JunkYard           = 'junkyard';
    case Lighthouse         = 'lighthouse';
    case FishingVillage     = 'fishing_village';
    case GasStation         = 'gas_station';
    case Supermarket        = 'supermarket';
    case DeepSea            = 'deep_sea';
    case JungleZiggurat     = 'jungle_ziggurat';

    public function label(): string
    {
        return match($this) {
            self::LaunchSite         => 'Launch Site',
            self::AirfieldOnly       => 'Airfield',
            self::MilitaryTunnels    => 'Military Tunnels',
            self::WaterTreatment     => 'Water Treatment Plant',
            self::PowerPlant         => 'Power Plant',
            self::TrainYard          => 'Train Yard',
            self::Excavator          => 'Giant Excavator Pit',
            self::HarborSmall        => 'Small Harbor',
            self::HarborLarge        => 'Large Harbor',
            self::OilRigSmall        => 'Small Oil Rig',
            self::OilRigLarge        => 'Large Oil Rig',
            self::Bandit             => 'Bandit Camp',
            self::Outpost            => 'Outpost',
            self::Sewer              => 'Sewer Branch',
            self::RadTown            => 'Radtown',
            self::Satellite          => 'Satellite Dish',
            self::Dome               => 'The Dome',
            self::ArcticBase         => 'Arctic Research Base',
            self::AbandonedCabins    => 'Abandoned Cabins',
            self::JunkYard           => 'Junkyard',
            self::Lighthouse         => 'Lighthouse',
            self::FishingVillage     => 'Fishing Village',
            self::GasStation         => 'Gas Station',
            self::Supermarket        => 'Supermarket',
            self::DeepSea            => 'Deep Sea',
            self::JungleZiggurat     => 'Jungle Ziggurat',
        };
    }

    public function category(): string
    {
        return match($this) {
            self::LaunchSite, self::AirfieldOnly, self::MilitaryTunnels,
            self::WaterTreatment, self::PowerPlant, self::TrainYard,
            self::Excavator, self::Dome, self::Sewer, self::DomeRadtown,
            self::ArcticBase                                            => 'Monuments',

            self::HarborSmall, self::HarborLarge,
            self::OilRigSmall, self::OilRigLarge , self::DeepSea        => 'Water Monuments',

            self::Bandit, self::Outpost                                 => 'Safe Zones',

            self::Satellite, self::Lighthouse,
            self::FishingVillage, self::GasStation, self::Supermarket,
            self::AbandonedCabins, self::JunkYard , self::RadTown,
            self::JungleZiggurat                                        => 'Small Monuments',
        };
    }

    public static function groupedByCategory(): array
    {
        $grouped = [];
        foreach (self::cases() as $case) {
            $grouped[$case->category()][] = $case;
        }
        return $grouped;
    }
}