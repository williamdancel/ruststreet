export const HOURS_PLAYED_OPTIONS = [
    { value: 'under_100', label: 'Under 100 hours' },
    { value: '100_500', label: '100 – 500 hours' },
    { value: '500_1000', label: '500 – 1,000 hours' },
    { value: '1000_2000', label: '1,000 – 2,000 hours' },
    { value: '2000_3000', label: '2,000 – 3,000 hours' },
    { value: '3000_4000', label: '3,000 – 4,000 hours' },
    { value: '4000_5000', label: '4,000 – 5,000 hours' },
    { value: '5000_6000', label: '5,000 – 6,000 hours' },
    { value: '6000_7000', label: '6,000 – 7,000 hours' },
    { value: '7000_8000', label: '7,000 – 8,000 hours' },
    { value: '8000_9000', label: '8,000 – 9,000 hours' },
    { value: '9000_10000', label: '9,000 – 10,000 hours' },
    { value: '10000_15000', label: '10,000 – 15,000 hours' },
    { value: '15000_20000', label: '15,000 – 20,000 hours' },
    { value: '20000_plus', label: '20,000+ hours' },
]

export const GROUP_PREFERENCE_OPTIONS = [
    { value: 'solo',  label: 'Solo' },
    { value: 'duo',   label: 'Duo' },
    { value: 'trio',  label: 'Trio' },
    { value: 'quad',  label: 'Quad' },
    { value: 'group', label: 'Group (5–15)' },
    { value: 'zerg',  label: 'Zerg (16–40+)' },
]

export const REGION_OPTIONS = [
    { value: 'NA',  label: 'North America' },
    { value: 'EU',  label: 'Europe' },
    { value: 'SEA',  label: 'South East Asia' },
    { value: 'AU', label: 'Oceania (AU)' },
    { value: 'SA',  label: 'South America' },
    { value: 'AF',  label: 'Africa' },
]

export const ROLE_TAGS = [
    'pvp',
    'raider',

    'node_farmer',
    'tea_farmer',
    'animal_farmer',
    'fish_farmer',
    'components_farmer',
    'fertilizer_farmer',

    'builder',
    'base_automation',
    'base_build',

    'electrician',

    'monument_knowledge',

    'minicopter_pilot',
    'scrapheli_pilot',
    'attackheli_pilot',

    'car_enthusiast',
    'boat_builder',
    'scrap_gambler',

    'not_sleeping',
]

export const SKILL_DEFS = [
    { key: 'skill_raider',              label: 'Raider' },
    { key: 'skill_pvp',                 label: 'PVP' },
    { key: 'skill_node_farmer',         label: 'Node Farmer' },
    { key: 'skill_tea_farmer',          label: 'Tea Farmer' },
    { key: 'skill_fish_farmer',         label: 'Fish Farmer' },
    { key: 'skill_monument_knowledge',  label: 'Monument Knowledge' },
    { key: 'skill_components_farmer',   label: 'Components Farmer' },
    { key: 'skill_electrician',         label: 'Electrician' },
    { key: 'skill_base_build',          label: 'Base Builder' },
    { key: 'skill_base_automation',     label: 'Base Automation' },
    { key: 'skill_minicopter_pilot',    label: 'Minicopter Pilot' },
    { key: 'skill_scrap_heli_pilot',    label: 'Scrap Heli Pilot' },
    { key: 'skill_attack_heli_pilot',   label: 'Attack Heli Pilot' },
    { key: 'skill_fertilizer_farmer',   label: 'Fertilizer Farmer' },
    { key: 'skill_car_enthusiast',      label: 'Car Enthusiast' },
    { key: 'skill_boat_builder',        label: 'Boat Builder' },
    { key: 'skill_scrap_gambler',       label: 'Scrap Gambler' },
]

export const FAVORITE_WEAPON_OPTIONS = [
    // Pistols
    'Revolver',
    'Semi-Automatic Pistol',
    'Python Revolver',
    'M92 Pistol',
    'Nailgun',
    'Eoka Pistol',
    'P17 Prototype Pistol',

    // SMGs
    'Thompson',
    'Custom SMG',
    'MP5A4',

    // Shotguns
    'Waterpipe Shotgun',
    'Double Barrel Shotgun',
    'Pump Shotgun',
    'SPAS-12',
    'M4 Shotgun',

    // Rifles
    'Semi-Automatic Rifle',
    'Assault Rifle (AK)',
    'LR-300',
    'M249',
    'Bolt Action Rifle',
    'L96 Rifle',
    'M39 Rifle',
    'Handmade LMG',
    'M16A2',

    // Bows
    'Hunting Bow',
    'Compound Bow',
    'Crossbow',

    // Melee
    'Salvaged Sword',
    'Salvaged Cleaver',
    'Stone Spear',
    'Bone Knife',
    'Combat Knife',
    'Longsword',

    // Explosives
    'Rocket Launcher',
    'Grenade Launcher',
    'Beancan Grenade',
    'Satchel Charge',
    'C4 (Timed Explosive)',

    // Other
    'Flame Thrower',
    'Minigun',
    'Snowball Gun',
]

export const FAVORITE_MONUMENT_OPTIONS = [
    { value: 'launch_site', label: 'Launch Site' },
    { value: 'airfield', label: 'Airfield' },
    { value: 'military_tunnels', label: 'Military Tunnels' },
    { value: 'water_treatment', label: 'Water Treatment Plant' },
    { value: 'power_plant', label: 'Power Plant' },
    { value: 'train_yard', label: 'Train Yard' },
    { value: 'excavator', label: 'Giant Excavator Pit' },
    { value: 'harbor_small', label: 'Small Harbor' },
    { value: 'harbor_large', label: 'Large Harbor' },
    { value: 'oil_rig_small', label: 'Small Oil Rig' },
    { value: 'oil_rig_large', label: 'Large Oil Rig' },
    { value: 'bandit_camp', label: 'Bandit Camp' },
    { value: 'outpost', label: 'Outpost' },
    { value: 'sewer_branch', label: 'Sewer Branch' },
    { value: 'dome', label: 'The Dome' },
    { value: 'satellite_dish', label: 'Satellite Dish' },
    { value: 'arctic_research_base', label: 'Arctic Research Base' },
    { value: 'abandoned_cabins', label: 'Abandoned Cabins' },
    { value: 'junkyard', label: 'Junkyard' },
    { value: 'lighthouse', label: 'Lighthouse' },
    { value: 'fishing_village', label: 'Fishing Village' },
    { value: 'gas_station', label: 'Gas Station' },
    { value: 'supermarket', label: 'Supermarket' },
    { value: 'deep_sea', label: 'Deep Sea' },
    { value: 'jungle_ziggurat', label: 'Jungle Ziggurat' },
]

export const COUNTRIES = [
    { code: 'PH', name: 'Philippines' }, { code: 'ID', name: 'Indonesia' }, { code: 'MY', name: 'Malaysia' },
    { code: 'SG', name: 'Singapore' }, { code: 'TH', name: 'Thailand' }, { code: 'VN', name: 'Vietnam' },
    { code: 'JP', name: 'Japan' }, { code: 'KR', name: 'South Korea' }, { code: 'CN', name: 'China' },
    { code: 'IN', name: 'India' }, { code: 'AU', name: 'Australia' }, { code: 'NZ', name: 'New Zealand' },
    { code: 'GB', name: 'United Kingdom' }, { code: 'DE', name: 'Germany' }, { code: 'FR', name: 'France' },
    { code: 'NL', name: 'Netherlands' }, { code: 'ES', name: 'Spain' }, { code: 'IT', name: 'Italy' },
    { code: 'PL', name: 'Poland' }, { code: 'SE', name: 'Sweden' }, { code: 'NO', name: 'Norway' },
    { code: 'US', name: 'United States' }, { code: 'CA', name: 'Canada' }, { code: 'MX', name: 'Mexico' },
    { code: 'BR', name: 'Brazil' }, { code: 'AR', name: 'Argentina' }, { code: 'CL', name: 'Chile' },
    { code: 'ZA', name: 'South Africa' },
]