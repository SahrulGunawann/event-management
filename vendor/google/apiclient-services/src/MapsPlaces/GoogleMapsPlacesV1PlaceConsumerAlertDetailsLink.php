<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1PlaceConsumerAlertDetailsLink extends \Google\Model
{
  
  public $title;
  
  public $uri;

  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleMapsPlacesV1PlaceConsumerAlertDetailsLink::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1PlaceConsumerAlertDetailsLink');
