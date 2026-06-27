<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Bayut API Service
 * Handles property listing creation on Bayut portal
 */
class BayutAPI
{
    private $ci;
    private $baseUrl = 'https://api.bayut.com/v1';

    public function __construct()
    {
        $this->ci = &get_instance();
        $this->ci->load->database();
    }

    /**
     * Get API token for a given city
     * 
     * @param string $city City name (dubai or abu_dhabi)
     * @return string|null Bearer token or null
     */
    public function getToken($city)
    {
        $option = (strtolower($city) === 'dubai') ? 'bayut_listing_api_key_1' : 'bayut_listing_api_key_2';
        $token = get_option($option);

        if (empty($token)) {
            log_activity('Bayut Listing API: Missing API token for ' . $option);
            return null;
        }
        return $token;
        ///commented for testing currently
        // return '46540240|vWKVHtOb3wYEhJtkOYTu9q9y5fTtekB0IgEhdX1p608c2482';
        // return '52786845|xJ7nsTXWmO040jiRX63O31TBhr0ccjxO786fXPHJ1f22994a';
    }

    /**
     * Create a property listing on Bayut
     * 
     * @param string $token Bearer token
     * @param array $propertyData Formatted property payload
     * @return array Response with success status and data/error
     */
    public function createListing($token, $propertyData)
    {
        $url = $this->baseUrl . '/properties';

        $jsonPayload = json_encode($propertyData);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonPayload);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Content-Type: application/json',
            'Accept: application/json',
            'Content-Length: ' . strlen($jsonPayload),
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            log_activity('Bayut API CURL Error on listing create: ' . $curlError);
            return ['success' => false, 'error' => 'Connection error: ' . $curlError];
        }

        $responseData = json_decode($response, true);

        if ($httpCode === 201 || $httpCode === 200) {
            log_activity('Bayut API: Listing created successfully ' . $response);
            return ['success' => true, 'data' => $responseData];
        }

        $errorMessage = 'Failed to create Bayut listing';
        if (isset($responseData['message'])) {
            $errorMessage = $responseData['message'];
        }
        if (!empty($responseData['errors']) && is_array($responseData['errors'])) {
            $fieldErrors = [];
            foreach ($responseData['errors'] as $field => $messages) {
                $fieldErrors[] = $field . ': ' . (is_array($messages) ? implode(', ', $messages) : $messages);
            }
            $errorMessage .= ' — ' . implode('; ', $fieldErrors);
        }

        log_activity('Bayut API: Failed to create listing. HTTP ' . $httpCode . ' - ' . substr($response, 0, 1000));
        return ['success' => false, 'error' => $errorMessage, 'details' => $responseData];
    }

    /**
     * Publish a listing (attach products) after creation
     * POST /v1/properties/{property_id}/products/attach
     *
     * @param string $token Bearer token
     * @param int $propertyId Bayut property ID from create response
     * @return array Response with success status and data/error
     */
    public function publishListing($token, $propertyId)
    {
        $url = $this->baseUrl . '/properties/' . $propertyId . '/products/attach';

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['portal' => 'bayut']));
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Content-Type: application/json',
            'Accept: application/json',
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            log_activity('Bayut API CURL Error on publish: ' . $curlError);
            return ['success' => false, 'error' => 'Connection error: ' . $curlError];
        }

        $responseData = json_decode($response, true);

        if ($httpCode === 201 || $httpCode === 200) {
            log_activity('Bayut API: Listing published successfully [ID: ' . $propertyId . '] ' . $response);
            return ['success' => true, 'data' => $responseData];
        }

        $errorMessage = 'Failed to publish Bayut listing';
        if (isset($responseData['message'])) {
            $errorMessage = $responseData['message'];
        }
        if (!empty($responseData['errors']) && is_array($responseData['errors'])) {
            $fieldErrors = [];
            foreach ($responseData['errors'] as $field => $messages) {
                $fieldErrors[] = $field . ': ' . (is_array($messages) ? implode(', ', $messages) : $messages);
            }
            $errorMessage .= ' — ' . implode('; ', $fieldErrors);
        }

        log_activity('Bayut API: Failed to publish listing [ID: ' . $propertyId . ']. HTTP ' . $httpCode . ' - ' . substr($response, 0, 1000));
        return ['success' => false, 'error' => $errorMessage, 'details' => $responseData];
    }

    /**
     * Search for a location on Bayut by title
     * GET /v1/locations?title=...
     *
     * @param string $token Bearer token
     * @param string $title Location title to search
     * @return int|null Location ID or null
     */
    public function searchLocation($token, $title)
    {
        $url = $this->baseUrl . '/locations?' . http_build_query(['title' => $title]);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json',
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError || $httpCode !== 200) {
            log_activity('Bayut API: Location search failed for "' . $title . '". HTTP ' . $httpCode . ' - ' . $curlError);
            return null;
        }

        $responseData = json_decode($response, true);

        if (!empty($responseData['data']) && is_array($responseData['data']) && count($responseData['data']) > 0) {
            return $responseData['data'][0]['id'];
        }

        log_activity('Bayut API: No location found for "' . $title . '"');
        return null;
    }

    /**
     * Search for locations on Bayut by title and return full list
     * GET /v1/locations?title=...
     *
     * @param string $token Bearer token
     * @param string $title Location title to search
     * @return array List of locations with id and name
     */
    public function searchLocations($token, $title)
    {
        if (empty($title)) {
            return [];
        }

        $url = $this->baseUrl . '/locations?' . http_build_query(['title' => $title]);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json',
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError || $httpCode !== 200 || !$response) {
            return [];
        }

        $responseData = json_decode($response, true);
        $results = [];

        if (!empty($responseData['data']) && is_array($responseData['data'])) {
            foreach ($responseData['data'] as $loc) {
                $results[] = [
                    'id' => $loc['id'] ?? '',
                    'name' => $loc['title']['en'] ?? '',
                ];
            }
        }

        return $results;
    }

    /**
     * Get location name by ID
     *
     * @param string $token Bearer token
     * @param string|int $locationId Location ID
     * @return string Location name or ID if not found
     */
    ///doesnt support getting locaiton by id
    public function getLocationNameById($token, $locationId)
    {
        if (empty($locationId) || empty($token)) {
            log_activity('Bayut API: Empty location ID or token');
            return '';
        }
        return $locationId;
        // $url = $this->baseUrl . '/locations/' . $locationId;

        // $ch = curl_init($url);
        // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        // curl_setopt($ch, CURLOPT_ENCODING, '');
        // curl_setopt($ch, CURLOPT_HTTPHEADER, [
        //     'Authorization: Bearer ' . $token,
        //     'Accept: application/json',
        // ]);

        // $response = curl_exec($ch);
        // $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        // $curlError = curl_error($ch);
        // curl_close($ch);

        // if ($httpCode !== 200 || !$response) {
        //     log_activity('Bayut API: Failed to get location name for ID ' . $locationId . '. HTTP ' . $httpCode . ' - ' . json_encode($response));
        //     return '';
        // }

        // $responseData = json_decode($response, true);

        // // Log the response structure for debugging
        // // log_activity('Bayut API Response for location ' . $locationId . ': ' . substr(json_encode($responseData), 0, 500));

        // if (isset($responseData['data']['name'])) {
        //     return $responseData['data']['name'];
        // } elseif (isset($responseData['data']['title'])) {
        //     return $responseData['data']['title'];
        // }

        // log_activity('Bayut API: No name/title found in response for location ID ' . $locationId);
        // return '';
    }

    /**
     * Get categories from Bayut
     * GET /v1/categories
     *
     * @param string $token Bearer token
     * @return array List of categories or empty array
     */
    public function getCategories($token)
    {
        $url = $this->baseUrl . '/categories';

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json',
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError || $httpCode !== 200) {
            log_activity('Bayut API: Failed to fetch categories. HTTP ' . $httpCode . ' - ' . $curlError);
            return [];
        }

        $responseData = json_decode($response, true);
        return $responseData['data'] ?? [];
    }

    /**
     * Get amenities from Bayut
     * GET /v1/amenities
     *
     * @param string $token Bearer token
     * @return array List of amenities or empty array
     */
    public function getAmenities($token)
    {
        $url = $this->baseUrl . '/amenities';

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json',
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError || $httpCode !== 200) {
            log_activity('Bayut API: Failed to fetch amenities. HTTP ' . $httpCode . ' - ' . $curlError);
            return [];
        }

        $responseData = json_decode($response, true);
        return $responseData['data'] ?? [];
    }

    /**
     * Map CRM property data to Bayut listing payload
     * 
     * @param object $property Property object from database
     * @return array Formatted payload for Bayut API
     */
    public function mapPropertyToListing($property, $token = null)
    {
        // --- Purpose ---
        // DB stores: 'For Sale', 'For Rent'
        // Bayut expects: 'sale', 'rent'
        $purpose = 'rent';
        if (isset($property->purpose) && stripos($property->purpose, 'sale') !== false) {
            $purpose = 'sale';
        }

        $bayutCategorySlug = 'apartment'; // Default fallback
        if (!empty($property->bayut_property_type) && $token) {
            $categories = $this->getCategories($token);
            $targetId = $property->bayut_property_type;

            foreach ($categories as $cat) {
                if (isset($cat['id']) && $cat['id'] == $targetId) {
                    $bayutCategorySlug = isset($cat['slug']) ? $cat['slug'] : $bayutCategorySlug;
                    break;
                }

                $subCats = isset($cat['subCategories']) ? $cat['subCategories'] : (isset($cat['children']) ? $cat['children'] : []);
                if (!empty($subCats)) {
                    foreach ($subCats as $sub) {
                        if (isset($sub['id']) && $sub['id'] == $targetId) {
                            $bayutCategorySlug = isset($sub['slug']) ? $sub['slug'] : $bayutCategorySlug;
                            break 2;
                        }
                    }
                }
            }
        }

        // --- Build payload ---
        $payload = [
            'reference' => $property->property_reference ?? ('REF-' . $property->id),
            'title' => [
                'en' => mb_substr($property->project_name ?? '', 0, 100),
            ],
            'description' => [
                'en' => mb_substr(strip_tags($property->description ?? ''), 0, 8000),
            ],
            ///logged in user email address
            'user_email' => get_staff(get_staff_user_id())->email,
            // 'user_email' => $this->session->userdata('email'),
            'construction_status' => 'completed',
            'purpose' => $purpose,
            'category' => $bayutCategorySlug,
            'location_id' => !empty($property->bayut_location) ? $property->bayut_location : 14550,
            'price' => intval($property->price ?? 0),
        ];

        // --- Area ---
        if (!empty($property->area)) {
            $payload['area'] = round(floatval($property->area));
        }

        // --- Bedrooms ---
        if (isset($property->bedrooms) && $property->bedrooms !== '') {
            $payload['bedrooms'] = intval($property->bedrooms) == 0 ? -1 : intval($property->bedrooms);
        }

        // --- Bathrooms ---
        if (isset($property->bathrooms) && $property->bathrooms !== '') {
            $payload['bathrooms'] = intval($property->bathrooms);
        }

        // --- Furnishing Status ---
        // Bayut expects: 'furnished', 'unfurnished'
        if (!empty($property->furnishing)) {
            $f = strtolower($property->furnishing);
            if (strpos($f, 'unfurnished') !== false) {
                $payload['furnishing_status'] = 'unfurnished';
            } else if (strpos($f, 'furnished') !== false) {
                $payload['furnishing_status'] = 'furnished';
            }
        }

        // --- Construction Status ---
        // CRM listing_type: 'off-plan' or 'secondary'
        // Bayut: 'under-construction' or 'completed'
        // if (!empty($property->listing_type)) {
        //     $lt = strtolower($property->listing_type);
        //     if (strpos($lt, 'off') !== false || strpos($lt, 'plan') !== false) {
        //         $payload['construction_status'] = 'under-construction';
        //     } else {
        //         $payload['construction_status'] = 'completed';
        //     }
        // }

        // --- Permit Number ---
        if (!empty($property->permit_number)) {
            $payload['permit_number'] = $property->permit_number;
        }

        // --- Rental details (only for rent) ---
        if ($purpose === 'rent') {
            $rentDuration = strtolower($property->rent_duration ?? 'yearly');
            $freqMap = [
                'yearly' => 'yearly',
                'monthly' => 'monthly',
                'weekly' => 'weekly',
                'daily' => 'daily',
            ];
            $payload['rental_details'] = [
                'rent_frequency' => $freqMap[$rentDuration] ?? 'yearly',
            ];
        }

        // --- Images ---
        $images = [];

        // Use thumbnail as main image if available
        if (!empty($property->thumbnail)) {
            $images[] = [
                'title' => 'Main Image',
                'path' => $property->thumbnail,
                'is_main' => true,
            ];
        }

        // Process architecture_images
        if (!empty($property->architecture_images)) {
            $archImages = is_string($property->architecture_images)
                ? json_decode($property->architecture_images, true)
                : $property->architecture_images;

            if (!empty($archImages) && is_array($archImages)) {
                $imgCounter = 1;
                foreach ($archImages as $index => $imageUrl) {
                    if (!empty($imageUrl)) {
                        // Skip if this URL was already added as thumbnail/main
                        if (!empty($property->thumbnail) && $imageUrl === $property->thumbnail) {
                            continue;
                        }

                        // Check if image URL contains spaces
                        if (strpos($imageUrl, ' ') !== false) {
                            continue;
                        }

                        $images[] = [
                            'title' => 'Image ' . ($imgCounter++),
                            'path' => $imageUrl,
                            'is_main' => empty($images), // first image is main if no thumbnail
                        ];
                    }
                }
            }
        }

        if (!empty($images)) {
            $payload['images'] = $images;
        }

        // --- Videos ---
        if (!empty($property->youtube_video_link)) {
            $payload['videos'] = [
                [
                    'title' => 'Property Video',
                    'host' => 'youtube',
                    'link' => $property->youtube_video_link,
                ],
            ];
        }

        // --- Amenities ---
        // Use bayut_amenities field (JSON array of amenity IDs)
        if (!empty($property->bayut_amenities)) {
            $amenityIds = is_string($property->bayut_amenities)
                ? json_decode($property->bayut_amenities, true)
                : $property->bayut_amenities;

            if (!empty($amenityIds) && is_array($amenityIds)) {
                $bayutAmenities = [];
                foreach ($amenityIds as $amenityId) {
                    $bayutAmenities[] = [
                        'id' => strval($amenityId),
                        'value' => 'true',
                    ];
                }
                if (!empty($bayutAmenities)) {
                    $payload['amenities'] = $bayutAmenities;
                }
            }
        }

        return $payload;
    }

    /**
     * Get Bayut user ID by email
     * GET /v1/users?email=...
     *
     * @param string $token Bearer token
     * @param string $email User email
     * @return int|null User ID or null
     */
    public function getUserByEmail($token, $email)
    {
        $url = $this->baseUrl . '/users?' . http_build_query(['email' => $email]);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json',
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError || $httpCode !== 200) {
            log_activity('Bayut API: User search failed for "' . $email . '". HTTP ' . $httpCode . ' - ' . $curlError);
            return null;
        }

        $responseData = json_decode($response, true);

        if (!empty($responseData['data']) && is_array($responseData['data']) && count($responseData['data']) > 0) {
            return $responseData['data'][0]['id'];
        }

        log_activity('Bayut API: No user found for email "' . $email . '"');
        return null;
    }

    /**
     * Update a property listing on Bayut
     * PUT /v1/properties/{listing_id}
     *
     * @param string $token Bearer token
     * @param int $listingId Bayut listing ID
     * @param array $propertyData Formatted property payload
     * @return array Response with success status and data/error
     */
    public function updateListing($token, $listingId, $propertyData)
    {
        $url = $this->baseUrl . '/properties/' . $listingId;

        $jsonPayload = json_encode($propertyData);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonPayload);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Content-Type: application/json',
            'Accept: application/json',
            'Content-Length: ' . strlen($jsonPayload),
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            log_activity('Bayut API CURL Error on listing update: ' . $curlError);
            return ['success' => false, 'error' => 'Connection error: ' . $curlError];
        }

        $responseData = json_decode($response, true);

        if ($httpCode === 200 || $httpCode === 201) {
            log_activity('Bayut API: Listing updated successfully [ID: ' . $listingId . '] ' . $response);
            return ['success' => true, 'data' => $responseData];
        }

        $errorMessage = 'Failed to update Bayut listing';
        if (isset($responseData['message'])) {
            $errorMessage = $responseData['message'];
        }
        if (!empty($responseData['errors']) && is_array($responseData['errors'])) {
            $fieldErrors = [];
            foreach ($responseData['errors'] as $field => $messages) {
                $fieldErrors[] = $field . ': ' . (is_array($messages) ? implode(', ', $messages) : $messages);
            }
            $errorMessage .= ' — ' . implode('; ', $fieldErrors);
        }

        log_activity('Bayut API: Failed to update listing [ID: ' . $listingId . ']. HTTP ' . $httpCode . ' - ' . substr($response, 0, 1000));
        return ['success' => false, 'error' => $errorMessage, 'details' => $responseData];
    }

    /**
     * Delete a property listing on Bayut
     * DELETE /v1/properties/{listing_id}
     *
     * @param string $token Bearer token
     * @param int $listingId Bayut listing ID
     * @return array Response with success status and data/error
     */
    public function deleteListing($token, $listingId)
    {
        $url = $this->baseUrl . '/properties/' . $listingId;

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Accept: application/json',
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            log_activity('Bayut API CURL Error on listing delete: ' . $curlError);
            return ['success' => false, 'error' => 'Connection error: ' . $curlError];
        }

        $responseData = json_decode($response, true);

        if ($httpCode === 200) {
            log_activity('Bayut API: Listing deleted successfully [ID: ' . $listingId . ']');
            return ['success' => true, 'data' => $responseData];
        }

        $errorMessage = 'Failed to delete Bayut listing';
        if (isset($responseData['message'])) {
            $errorMessage = $responseData['message'];
        }
        if (!empty($responseData['errors']) && is_array($responseData['errors'])) {
            $fieldErrors = [];
            foreach ($responseData['errors'] as $field => $messages) {
                $fieldErrors[] = is_array($messages) ? implode(', ', $messages) : $messages;
            }
            $errorMessage = implode(' ', $fieldErrors);
        }

        log_activity('Bayut API: Failed to delete listing [ID: ' . $listingId . ']. HTTP ' . $httpCode . ' - ' . substr($response, 0, 1000));
        return ['success' => false, 'error' => $errorMessage, 'details' => $responseData];
    }

    /**
     * Map CRM property data to Bayut update payload
     * All required fields must be present regardless of what changed
     *
     * @param object $property Property object from database
     * @param string $token Bearer token (for category/user lookup)
     * @return array Formatted update payload for Bayut API
     */
    public function mapPropertyToUpdatePayload($property, $token)
    {
        // --- user_id via /v1/users?email= ---
        $staffEmail = get_staff(get_staff_user_id())->email;
        $userId = $this->getUserByEmail($token, $staffEmail);

        // --- Purpose ---
        $purpose = 'rent';
        if (isset($property->purpose) && stripos($property->purpose, 'sale') !== false) {
            $purpose = 'sale';
        }

        // --- Category slug ---
        $bayutCategorySlug = 'apartment';
        if (!empty($property->bayut_property_type) && $token) {
            $categories = $this->getCategories($token);
            $targetId = $property->bayut_property_type;

            foreach ($categories as $cat) {
                if (isset($cat['id']) && $cat['id'] == $targetId) {
                    $bayutCategorySlug = isset($cat['slug']) ? $cat['slug'] : $bayutCategorySlug;
                    break;
                }

                $subCats = isset($cat['subCategories']) ? $cat['subCategories'] : (isset($cat['children']) ? $cat['children'] : []);
                if (!empty($subCats)) {
                    foreach ($subCats as $sub) {
                        if (isset($sub['id']) && $sub['id'] == $targetId) {
                            $bayutCategorySlug = isset($sub['slug']) ? $sub['slug'] : $bayutCategorySlug;
                            break 2;
                        }
                    }
                }
            }
        }

        // --- Location ID ---
        $locationId = !empty($property->bayut_location) ? $property->bayut_location : 14550;

        // --- Build required payload ---
        $payload = [
            'reference' => !empty($property->property_reference) ? $property->property_reference : ('REF-' . $property->id),
            'title' => [
                'en' => mb_substr(!empty($property->project_name) ? $property->project_name : 'Untitled Property', 0, 100),
            ],
            'description' => [
                'en' => mb_substr(strip_tags(!empty($property->description) ? $property->description : 'No description available'), 0, 8000),
            ],
            'purpose' => $purpose,
            'category' => $bayutCategorySlug,
            'location_id' => $locationId,
            'price' => intval(!empty($property->price) ? $property->price : 0),
            'area' => !empty($property->area) ? round(floatval($property->area)) : 0,
            'permit_number' => !empty($property->permit_number) ? $property->permit_number : '',
            'construction_status' => 'completed',
        ];

        // Add user_id if resolved
        if ($userId) {
            $payload['user_id'] = $userId;
        }

        // --- Bedrooms ---
        if (isset($property->bedrooms) && $property->bedrooms !== '') {
            $payload['bedrooms'] = intval($property->bedrooms) == 0 ? -1 : intval($property->bedrooms);
        }

        // --- Bathrooms ---
        if (isset($property->bathrooms) && $property->bathrooms !== '') {
            $payload['bathrooms'] = intval($property->bathrooms);
        }

        // --- Furnishing Status ---
        if (!empty($property->furnishing)) {
            $f = strtolower($property->furnishing);
            if (strpos($f, 'unfurnished') !== false) {
                $payload['furnishing_status'] = 'unfurnished';
            } elseif (strpos($f, 'furnished') !== false) {
                $payload['furnishing_status'] = 'furnished';
            }
        }

        // --- Rental details (required if purpose is rent) ---
        if ($purpose === 'rent') {
            $rentDuration = !empty($property->rent_duration) ? strtolower($property->rent_duration) : 'yearly';
            $freqMap = [
                'yearly' => 'yearly',
                'monthly' => 'monthly',
                'weekly' => 'weekly',
                'daily' => 'daily',
            ];
            $payload['rental_details'] = [
                'rent_frequency' => isset($freqMap[$rentDuration]) ? $freqMap[$rentDuration] : 'yearly',
            ];
        }

        // --- Amenities (always remap from DB) ---
        $bayutAmenities = [];
        if (!empty($property->bayut_amenities)) {
            $amenityIds = is_string($property->bayut_amenities)
                ? json_decode($property->bayut_amenities, true)
                : $property->bayut_amenities;

            if (!empty($amenityIds) && is_array($amenityIds)) {
                foreach ($amenityIds as $amenityId) {
                    $bayutAmenities[] = [
                        'id' => strval($amenityId),
                        'value' => 'true',
                    ];
                }
            }
        }
        $payload['amenities'] = $bayutAmenities;

        // --- Images (always remap from DB) ---
        $images = [];

        if (!empty($property->thumbnail)) {
            $images[] = [
                'title' => 'Main Image',
                'path' => $property->thumbnail,
                'is_main' => true,
            ];
        }

        if (!empty($property->architecture_images)) {
            $archImages = is_string($property->architecture_images)
                ? json_decode($property->architecture_images, true)
                : $property->architecture_images;

            if (!empty($archImages) && is_array($archImages)) {
                $imgCounter = 1;
                foreach ($archImages as $imageUrl) {
                    if (!empty($imageUrl)) {
                        if (!empty($property->thumbnail) && $imageUrl === $property->thumbnail) {
                            continue;
                        }
                        if (strpos($imageUrl, ' ') !== false) {
                            continue;
                        }
                        $images[] = [
                            'title' => 'Image ' . ($imgCounter++),
                            'path' => $imageUrl,
                            'is_main' => empty($images),
                        ];
                    }
                }
            }
        }

        // Ensure at least an empty array
        $payload['images'] = $images;

        // --- Videos ---
        if (!empty($property->youtube_video_link)) {
            $payload['videos'] = [
                [
                    'title' => 'Property Video',
                    'host' => 'youtube',
                    'link' => $property->youtube_video_link,
                ],
            ];
        }

        return $payload;
    }
}
