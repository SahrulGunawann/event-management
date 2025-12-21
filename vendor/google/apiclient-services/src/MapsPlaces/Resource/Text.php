<?php


namespace Google\Service\MapsPlaces\Resource;

use Google\Service\MapsPlaces\GoogleMapsPlacesV1SearchTextRequest;
use Google\Service\MapsPlaces\GoogleMapsPlacesV1SearchTextResponse;


class Text extends \Google\Service\Resource
{
  
  public function search(GoogleMapsPlacesV1SearchTextRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], GoogleMapsPlacesV1SearchTextResponse::class);
  }
}


class_alias(Text::class, 'Google_Service_MapsPlaces_Resource_Text');
