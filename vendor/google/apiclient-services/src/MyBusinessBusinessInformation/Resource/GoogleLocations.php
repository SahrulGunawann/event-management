<?php


namespace Google\Service\MyBusinessBusinessInformation\Resource;

use Google\Service\MyBusinessBusinessInformation\SearchGoogleLocationsRequest;
use Google\Service\MyBusinessBusinessInformation\SearchGoogleLocationsResponse;


class GoogleLocations extends \Google\Service\Resource
{
  
  public function search(SearchGoogleLocationsRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], SearchGoogleLocationsResponse::class);
  }
}


class_alias(GoogleLocations::class, 'Google_Service_MyBusinessBusinessInformation_Resource_GoogleLocations');
