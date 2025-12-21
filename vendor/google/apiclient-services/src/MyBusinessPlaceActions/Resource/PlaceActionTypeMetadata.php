<?php


namespace Google\Service\MyBusinessPlaceActions\Resource;

use Google\Service\MyBusinessPlaceActions\ListPlaceActionTypeMetadataResponse;


class PlaceActionTypeMetadata extends \Google\Service\Resource
{
  
  public function listPlaceActionTypeMetadata($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPlaceActionTypeMetadataResponse::class);
  }
}


class_alias(PlaceActionTypeMetadata::class, 'Google_Service_MyBusinessPlaceActions_Resource_PlaceActionTypeMetadata');
