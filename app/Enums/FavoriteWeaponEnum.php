<?php
namespace App\Enums;

enum FavoriteWeaponEnum: string
{
    // Pistols
    case Revolver            = 'Revolver';
    case SemiAutoPistol      = 'Semi-Automatic Pistol';
    case PythonRevolver      = 'Python Revolver';
    case M92Pistol           = 'M92 Pistol';
    case Nailgun             = 'Nailgun';
    case EokaPistol          = 'Eoka Pistol';           
    case P17Prototype        = 'P17 Prototype Pistol';  

    // SMGs
    case Thompson            = 'Thompson';
    case CustomSMG           = 'Custom SMG';
    case MP5A4               = 'MP5A4';

    // Shotguns
    case WaterpipeShotgun    = 'Waterpipe Shotgun';
    case DoubleBarrel        = 'Double Barrel Shotgun';
    case PumpShotgun         = 'Pump Shotgun';
    case SPAS12              = 'SPAS-12';
    case M4Shotgun           = 'M4 Shotgun';            

    // Rifles
    case SemiAutoRifle       = 'Semi-Automatic Rifle';
    case AK47                = 'Assault Rifle (AK)';
    case LR300               = 'LR-300';
    case M249                = 'M249';
    case BoltAction          = 'Bolt Action Rifle';
    case L96                 = 'L96 Rifle';
    case M39Rifle            = 'M39 Rifle';             
    case HandmadeLMG         = 'Handmade LMG';          
    case M16A2               = 'M16A2';                 
    // Bows
    case HuntingBow          = 'Hunting Bow';
    case CompoundBow         = 'Compound Bow';
    case Crossbow            = 'Crossbow';

    // Melee
    case SalvagedSword       = 'Salvaged Sword';
    case SalvagedCleaver     = 'Salvaged Cleaver';
    case StoneSpear          = 'Stone Spear';
    case BoneKnife           = 'Bone Knife';
    case CombatKnife         = 'Combat Knife';
    case Longsword           = 'Longsword';

    // Explosives
    case RocketLauncher      = 'Rocket Launcher';
    case GrenadeLauncher     = 'Grenade Launcher';
    case BeancannGrenade     = 'Beancan Grenade';
    case SatchelCharge       = 'Satchel Charge';
    case C4                  = 'C4 (Timed Explosive)';

    // Other
    case Flamethrower        = 'Flame Thrower';
    case Minigun             = 'Minigun';
    case SnowballGun         = 'Snowball Gun';

    public function label(): string
    {
        return $this->value;
    }

    public function category(): string
    {
        return match($this) {
            self::Revolver, self::SemiAutoPistol, self::PythonRevolver,
            self::M92Pistol, self::Nailgun, self::EokaPistol,
            self::P17Prototype                                        => 'Pistols',

            self::Thompson, self::CustomSMG, self::MP5A4               => 'SMGs',

            self::WaterpipeShotgun, self::DoubleBarrel,
            self::PumpShotgun, self::SPAS12, self::M4Shotgun          => 'Shotguns',

            self::SemiAutoRifle, self::AK47, self::LR300,
            self::M249, self::BoltAction, self::L96,
            self::M39Rifle, self::HandmadeLMG, self::M16A2            => 'Rifles',

            self::HuntingBow, self::CompoundBow, self::Crossbow        => 'Bows',

            self::SalvagedSword, self::SalvagedCleaver, self::StoneSpear,
            self::BoneKnife, self::CombatKnife, self::Longsword        => 'Melee',

            self::RocketLauncher, self::GrenadeLauncher,
            self::BeancannGrenade, self::SatchelCharge, self::C4       => 'Explosives',

            self::Flamethrower, self::Minigun, self::SnowballGun       => 'Other',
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