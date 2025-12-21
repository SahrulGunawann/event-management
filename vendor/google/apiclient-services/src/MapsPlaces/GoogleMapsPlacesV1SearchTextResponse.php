<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1SearchTextResponse extends \Google\Collection
{
  protected $collection_key = 'routingSummaries';
  protected $contextualContentsType = GoogleMapsPlacesV1ContextualContent::class;
  protected $contextualContentsDataType = 'array';
  
  public $nextPageToken;
  protected $placesType = GoogleMapsPlacesV1Place::class;
  protected $placesDataType = 'array';
  protected $routingSummariesType = GoogleMapsPlacesV1RoutingSummary::class;
  protected $routingSummariesDataType = 'array';
  
  public $searchUri;

  
  public function setContextualContents($contextualContents)
  {
    $this->contextualContents = $contextualContents;
  }
  
  public function getContextualContents()
  {
    return $this->contextualContents;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPlaces($places)
  {
    $this->places = $places;
  }
  
  public function getPlaces()
  {
    return $this->places;
  }
  
  public function setRoutingSummaries($routingSummaries)
  {
    $this->routingSummaries = $routingSummaries;
  }
  
  public function getRoutingSummaries()
  {
    return $this->routingSummaries;
  }
  
  public function setSearchUri($searchUri)
  {
    $this->searchUri = $searchUri;
  }
  
  public function getSearchUri()
  {
    return $this->searchUri;
  }
}


class_alias(GoogleMapsPlacesV1SearchTextResponse::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1SearchTextResponse');
