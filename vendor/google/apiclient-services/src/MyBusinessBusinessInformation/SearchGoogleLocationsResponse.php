<?php


namespace Google\Service\MyBusinessBusinessInformation;

class SearchGoogleLocationsResponse extends \Google\Collection
{
  protected $collection_key = 'googleLocations';
  protected $googleLocationsType = GoogleLocation::class;
  protected $googleLocationsDataType = 'array';

  
  public function setGoogleLocations($googleLocations)
  {
    $this->googleLocations = $googleLocations;
  }
  
  public function getGoogleLocations()
  {
    return $this->googleLocations;
  }
}


class_alias(SearchGoogleLocationsResponse::class, 'Google_Service_MyBusinessBusinessInformation_SearchGoogleLocationsResponse');
