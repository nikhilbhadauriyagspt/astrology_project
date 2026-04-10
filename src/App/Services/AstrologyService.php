<?php
namespace App\Services;

use App\Prokerala\Client;

/**
 * High-level service to handle Astrology business logic (Fixed for Live API)
 */
class AstrologyService {
    private $client;

    public function __construct() {
        $this->client = new Client();
    }

    public function fetch($endpoint, $params = []) {
        return $this->client->fetch($endpoint, $params);
    }

    public function getDailyPanchang($lat, $lng, $datetime) {
        try {
            return $this->client->fetch('astrology/panchang', [
                'datetime' => $datetime,
                'coordinates' => "$lat,$lng",
                'ayanamsa' => 1
            ]);
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function getDailyHoroscope($sign, $datetime) {
        return $this->client->fetch('horoscope/daily/advanced', [
            'datetime' => $datetime,
            'sign' => $sign,
            'type' => 'all'
        ]);
    }

    public function getAdvancedPanchang($lat, $lng, $datetime) {
        return $this->client->fetch('astrology/advanced-panchang', [
            'datetime' => $datetime, 
            'coordinates' => "$lat,$lng",
            'ayanamsa' => 1
        ]);
    }

    public function getChoghadiya($lat, $lng, $datetime) {
        return $this->client->fetch('astrology/choghadiya', [
            'datetime' => $datetime, 
            'coordinates' => "$lat,$lng",
            'ayanamsa' => 1
        ]);
    }

    public function getHora($lat, $lng, $datetime) {
        return $this->client->fetch('astrology/hora', [
            'datetime' => $datetime, 
            'coordinates' => "$lat,$lng",
            'ayanamsa' => 1
        ]);
    }

    public function getWesternChart($lat, $lng, $datetime) {
        return $this->client->fetch('astrology/western-natal-chart', [
            'datetime' => $datetime, 
            'coordinates' => "$lat,$lng",
            'ayanamsa' => 1
        ]);
    }

    public function getDoshaStatus($endpoint, $lat, $lng, $datetime) {
        $apiEndpoint = ($endpoint === 'kaalsarp-dosha') ? 'kaal-sarp-dosha' : $endpoint;
        return $this->client->fetch('astrology/' . $apiEndpoint, [
            'datetime' => $datetime, 
            'coordinates' => "$lat,$lng",
            'ayanamsa' => 1
        ]);
    }

    public function getYogaDetails($lat, $lng, $datetime) {
        return $this->client->fetch('astrology/yoga', [
            'datetime' => $datetime, 
            'coordinates' => "$lat,$lng",
            'ayanamsa' => 1
        ]);
    }

    public function getVimshottariDasha($lat, $lng, $datetime) {
        return $this->client->fetch('astrology/dasha-periods', [
            'datetime' => $datetime, 
            'coordinates' => "$lat,$lng",
            'ayanamsa' => 1
        ]);
    }

    public function getPlanets($lat, $lng, $datetime) {
        return $this->client->fetch('astrology/planet-position', [
            'datetime' => $datetime, 
            'coordinates' => "$lat,$lng",
            'ayanamsa' => 1
        ]);
    }

    /**
     * Search for location coordinates using city name
     */
    public function searchLocation($city) {
        // Try common Prokerala location paths
        $res = $this->client->fetch('location/search', ['q' => $city]);
        if ($res['code'] === 404) {
            $res = $this->client->fetch('location', ['q' => $city]);
        }
        return $res;
    }

    public function getLifePathNumber($datetime) {
        return $this->client->fetch('numerology/life-path-number', ['datetime' => $datetime]);
    }

    public function getDestinyNumber($name) {
        $parts = explode(' ', trim($name));
        $first = $parts[0] ?? '';
        $last = $parts[count($parts)-1] ?? '';
        return $this->client->fetch('numerology/destiny-number', ['first_name' => $first, 'middle_name' => '', 'last_name' => $last]);
    }

    public function getSoulUrgeNumber($name) {
        $parts = explode(' ', trim($name));
        $first = $parts[0] ?? '';
        $last = $parts[count($parts)-1] ?? '';
        return $this->client->fetch('numerology/soul-urge-number', ['first_name' => $first, 'middle_name' => '', 'last_name' => $last]);
    }

    public function getPersonalityNumber($name) {
        $parts = explode(' ', trim($name));
        $first = $parts[0] ?? '';
        $last = $parts[count($parts)-1] ?? '';
        return $this->client->fetch('numerology/personality-number', ['first_name' => $first, 'middle_name' => '', 'last_name' => $last]);
    }

    public function getDetailedKundli($lat, $lng, $datetime) {
        return $this->client->fetch('astrology/kundli/advanced', [
            'datetime' => $datetime, 
            'coordinates' => "$lat,$lng",
            'ayanamsa' => 1
        ]);
    }

    public function getKpSystem($lat, $lng, $datetime) {
        return $this->client->fetch('astrology/kp-system', [
            'datetime' => $datetime, 
            'coordinates' => "$lat,$lng",
            'ayanamsa' => 1
        ]);
    }

    public function getPapaSamya($lat, $lng, $datetime) {
        return $this->client->fetch('astrology/papasamya', [
            'datetime' => $datetime, 
            'coordinates' => "$lat,$lng",
            'ayanamsa' => 1
        ]);
    }

    public function getAshtakavarga($lat, $lng, $datetime) {
        return $this->client->fetch('astrology/ashtakavarga', [
            'datetime' => $datetime, 
            'coordinates' => "$lat,$lng",
            'ayanamsa' => 1
        ]);
    }

    public function getSudarshanaChakra($lat, $lng, $datetime) {
        return $this->client->fetch('astrology/sudarshana-chakra', [
            'datetime' => $datetime, 
            'coordinates' => "$lat,$lng",
            'ayanamsa' => 1
        ]);
    }

    public function getDivisionalPlanetPosition($lat, $lng, $datetime, $division = 1) {
        return $this->client->fetch('astrology/divisional-planet-position', [
            'datetime' => $datetime, 
            'coordinates' => "$lat,$lng",
            'ayanamsa' => 1,
            'division' => $division
        ]);
    }

    public function getSadeSati($lat, $lng, $datetime) {
        return $this->client->fetch('astrology/sade-sati', [
            'datetime' => $datetime, 
            'coordinates' => "$lat,$lng",
            'ayanamsa' => 1
        ]);
    }

    public function getAdvancedMangalDosha($lat, $lng, $datetime) {
        return $this->client->fetch('astrology/mangal-dosha/advanced', [
            'datetime' => $datetime, 
            'coordinates' => "$lat,$lng",
            'ayanamsa' => 1
        ]);
    }

    public function getZodiacSigns() {
        return ['aries', 'taurus', 'gemini', 'cancer', 'leo', 'virgo', 'libra', 'scorpio', 'sagittarius', 'capricorn', 'aquarius', 'pisces'];
    }
}
?>