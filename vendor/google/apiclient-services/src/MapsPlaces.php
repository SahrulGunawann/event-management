<?php


namespace Google\Service;

use Google\Client;


class MapsPlaces extends \Google\Service
{
  
  const CLOUD_PLATFORM =
      "https://www.googleapis.com/auth/cloud-platform";
  
  const MAPS_PLATFORM_PLACES =
      "https://www.googleapis.com/auth/maps-platform.places";
  
  const MAPS_PLATFORM_PLACES_AUTOCOMPLETE =
      "https://www.googleapis.com/auth/maps-platform.places.autocomplete";
  
  const MAPS_PLATFORM_PLACES_DETAILS =
      "https://www.googleapis.com/auth/maps-platform.places.details";
  
  const MAPS_PLATFORM_PLACES_GETPHOTOMEDIA =
      "https://www.googleapis.com/auth/maps-platform.places.getphotomedia";
  
  const MAPS_PLATFORM_PLACES_NEARBYSEARCH =
      "https://www.googleapis.com/auth/maps-platform.places.nearbysearch";
  
  const MAPS_PLATFORM_PLACES_TEXTSEARCH =
      "https://www.googleapis.com/auth/maps-platform.places.textsearch";

  public $places;
  public $places_photos;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://places.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://places.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'places';

    $this->places = new MapsPlaces\Resource\Places(
        $this,
        $this->serviceName,
        'places',
        [
          'methods' => [
            'autocomplete' => [
              'path' => 'v1/places:autocomplete',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'get' => [
              'path' => 'v1/{+name}',
              'httpMethod' => 'GET',
              'parameters' => [
                'name' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'languageCode' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'regionCode' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'sessionToken' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],'searchNearby' => [
              'path' => 'v1/places:searchNearby',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'searchText' => [
              'path' => 'v1/places:searchText',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
    $this->places_photos = new MapsPlaces\Resource\PlacesPhotos(
        $this,
        $this->serviceName,
        'photos',
        [
          'methods' => [
            'getMedia' => [
              'path' => 'v1/{+name}',
              'httpMethod' => 'GET',
              'parameters' => [
                'name' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'maxHeightPx' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'maxWidthPx' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'skipHttpRedirect' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
              ],
            ],
          ]
        ]
    );
  }
}


class_alias(MapsPlaces::class, 'Google_Service_MapsPlaces');
