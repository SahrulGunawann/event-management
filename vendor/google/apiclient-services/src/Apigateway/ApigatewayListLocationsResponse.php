<?php


namespace Google\Service\Apigateway;

class ApigatewayListLocationsResponse extends \Google\Collection
{
  protected $collection_key = 'locations';
  protected $locationsType = ApigatewayLocation::class;
  protected $locationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ApigatewayListLocationsResponse::class, 'Google_Service_Apigateway_ApigatewayListLocationsResponse');
