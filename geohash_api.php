<?php

/**
 * GeoHash32 API Backend for Interactive Map
 * 
 * This file provides API endpoints for encoding and decoding geohashes
 * using the GeoHash32 library for the interactive Leaflet map.
 */

// Set headers for CORS and JSON response
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Include the GeoHash32 library
require_once __DIR__ . '/GeoHash32/vendor/autoload.php';

use GeoHash32\GeoHash32;

// Initialize error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

/**
 * Send JSON response
 */
function sendResponse($success, $data = null, $error = null)
{
    $response = ['success' => $success];

    if ($success && $data !== null) {
        $response = array_merge($response, $data);
    } elseif (!$success && $error !== null) {
        $response['error'] = $error;
    }

    echo json_encode($response, JSON_PRETTY_PRINT);
    exit();
}

/**
 * Validate latitude
 */
function validateLatitude($lat)
{
    return is_numeric($lat) && $lat >= -90 && $lat <= 90;
}

/**
 * Validate longitude
 */
function validateLongitude($lng)
{
    return is_numeric($lng) && $lng >= -180 && $lng <= 180;
}

/**
 * Validate precision
 */
function validatePrecision($precision)
{
    return is_numeric($precision) && $precision >= 1 && $precision <= 12;
}

/**
 * Validate geohash string
 */
function validateGeohash($geohash)
{
    if (empty($geohash) || !is_string($geohash)) {
        return false;
    }

    // Check length
    if (strlen($geohash) < 1 || strlen($geohash) > 12) {
        return false;
    }

    // Check valid Base32 characters (Crockford's Base32)
    $validChars = '0123456789bcdefghjkmnpqrstuvwxyz';
    for ($i = 0; $i < strlen($geohash); $i++) {
        if (strpos($validChars, strtolower($geohash[$i])) === false) {
            return false;
        }
    }

    return true;
}

try {
    // Only accept POST requests
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse(false, null, 'Only POST requests are allowed');
    }

    // Get JSON input
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        sendResponse(false, null, 'Invalid JSON input');
    }

    if (!isset($data['action'])) {
        sendResponse(false, null, 'Action parameter is required');
    }

    // Initialize GeoHash32
    $geo = new GeoHash32();

    switch ($data['action']) {
        case 'encode':
            // Validate required parameters
            if (!isset($data['lat']) || !isset($data['lng'])) {
                sendResponse(false, null, 'Latitude and longitude are required');
            }

            $lat = floatval($data['lat']);
            $lng = floatval($data['lng']);
            $precision = isset($data['precision']) ? intval($data['precision']) : 5;

            // Validate inputs
            if (!validateLatitude($lat)) {
                sendResponse(false, null, 'Invalid latitude. Must be between -90 and 90');
            }

            if (!validateLongitude($lng)) {
                sendResponse(false, null, 'Invalid longitude. Must be between -180 and 180');
            }

            if (!validatePrecision($precision)) {
                sendResponse(false, null, 'Invalid precision. Must be between 1 and 12');
            }

            // Set precision and encode
            $geo->setHashLength($precision);
            $geohash = $geo->encode($lat, $lng);

            // Get bounding box information
            $decoded = $geo->decode($geohash);

            sendResponse(true, [
                'geohash' => $geohash,
                'precision' => $precision,
                'bbox' => $decoded['bbox']
            ]);
            break;

        case 'decode':
            // Validate required parameters
            if (!isset($data['geohash'])) {
                sendResponse(false, null, 'Geohash parameter is required');
            }

            $geohash = trim($data['geohash']);

            // Validate geohash
            if (!validateGeohash($geohash)) {
                sendResponse(false, null, 'Invalid geohash format');
            }

            // Decode the geohash
            $decoded = $geo->decode($geohash);

            sendResponse(true, [
                'lat' => $decoded['lat'],
                'lng' => $decoded['lng'],
                'bbox' => $decoded['bbox'],
                'precision' => strlen($geohash)
            ]);
            break;

        case 'neighbors':
            // Get neighboring geohashes
            if (!isset($data['geohash'])) {
                sendResponse(false, null, 'Geohash parameter is required');
            }

            $geohash = trim($data['geohash']);

            if (!validateGeohash($geohash)) {
                sendResponse(false, null, 'Invalid geohash format');
            }

            // This would require implementing neighbor calculation
            // For now, we'll return the original hash
            sendResponse(true, [
                'center' => $geohash,
                'neighbors' => [] // TODO: Implement neighbor calculation
            ]);
            break;

        case 'info':
            // Get information about a geohash
            if (!isset($data['geohash'])) {
                sendResponse(false, null, 'Geohash parameter is required');
            }

            $geohash = trim($data['geohash']);

            if (!validateGeohash($geohash)) {
                sendResponse(false, null, 'Invalid geohash format');
            }

            $decoded = $geo->decode($geohash);

            // Calculate approximate area
            $latDiff = $decoded['bbox']['ne']['lat'] - $decoded['bbox']['sw']['lat'];
            $lngDiff = $decoded['bbox']['ne']['lng'] - $decoded['bbox']['sw']['lng'];

            // Approximate area in square kilometers
            $areaKm2 = $latDiff * $lngDiff * 111.32 * 111.32 * cos(deg2rad($decoded['lat']));

            // Get accuracy description
            $precision = strlen($geohash);
            $accuracyMap = [
                1 => ['distance' => '±2500km', 'description' => 'Continental'],
                2 => ['distance' => '±630km', 'description' => 'Regional'],
                3 => ['distance' => '±78km', 'description' => 'Large City'],
                4 => ['distance' => '±20km', 'description' => 'City'],
                5 => ['distance' => '±2.4km', 'description' => 'Neighborhood'],
                6 => ['distance' => '±610m', 'description' => 'Village/Town'],
                7 => ['distance' => '±76m', 'description' => 'Street'],
                8 => ['distance' => '±19m', 'description' => 'Building'],
                9 => ['distance' => '±2.4m', 'description' => 'Room'],
                10 => ['distance' => '±60cm', 'description' => 'Very Precise'],
                11 => ['distance' => '±7.5cm', 'description' => 'Extremely Precise'],
                12 => ['distance' => '±1.9cm', 'description' => 'Ultra Precise']
            ];

            $accuracy = isset($accuracyMap[$precision]) ? $accuracyMap[$precision] : ['distance' => 'Unknown', 'description' => 'Custom'];

            sendResponse(true, [
                'geohash' => $geohash,
                'lat' => $decoded['lat'],
                'lng' => $decoded['lng'],
                'bbox' => $decoded['bbox'],
                'precision' => $precision,
                'accuracy' => $accuracy,
                'area_km2' => round($areaKm2, 6),
                'url' => "https://geohash.org/{$geohash}"
            ]);
            break;

        case 'bulk_encode':
            // Encode multiple locations at once
            if (!isset($data['locations']) || !is_array($data['locations'])) {
                sendResponse(false, null, 'Locations array is required');
            }

            $precision = isset($data['precision']) ? intval($data['precision']) : 5;

            if (!validatePrecision($precision)) {
                sendResponse(false, null, 'Invalid precision. Must be between 1 and 12');
            }

            $geo->setHashLength($precision);
            $results = [];

            foreach ($data['locations'] as $index => $location) {
                if (!isset($location['lat']) || !isset($location['lng'])) {
                    $results[] = [
                        'index' => $index,
                        'error' => 'Missing lat or lng'
                    ];
                    continue;
                }

                $lat = floatval($location['lat']);
                $lng = floatval($location['lng']);

                if (!validateLatitude($lat) || !validateLongitude($lng)) {
                    $results[] = [
                        'index' => $index,
                        'error' => 'Invalid coordinates'
                    ];
                    continue;
                }

                try {
                    $geohash = $geo->encode($lat, $lng);
                    $decoded = $geo->decode($geohash);

                    $results[] = [
                        'index' => $index,
                        'lat' => $lat,
                        'lng' => $lng,
                        'geohash' => $geohash,
                        'bbox' => $decoded['bbox'],
                        'name' => isset($location['name']) ? $location['name'] : null
                    ];
                } catch (Exception $e) {
                    $results[] = [
                        'index' => $index,
                        'error' => $e->getMessage()
                    ];
                }
            }

            sendResponse(true, [
                'results' => $results,
                'precision' => $precision,
                'total' => count($data['locations']),
                'successful' => count(array_filter($results, function ($r) {
                    return !isset($r['error']);
                }))
            ]);
            break;

        default:
            sendResponse(false, null, 'Unknown action: ' . $data['action']);
    }
} catch (Exception $e) {
    // Log the error (in production, use proper logging)
    error_log('GeoHash32 API Error: ' . $e->getMessage());

    sendResponse(false, null, 'Internal server error: ' . $e->getMessage());
}
