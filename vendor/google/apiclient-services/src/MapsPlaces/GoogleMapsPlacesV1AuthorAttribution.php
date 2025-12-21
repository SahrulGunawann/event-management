<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1AuthorAttribution extends \Google\Model
{
  
  public $displayName;
  
  public $photoUri;
  
  public $uri;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setPhotoUri($photoUri)
  {
    $this->photoUri = $photoUri;
  }
  
  public function getPhotoUri()
  {
    return $this->photoUri;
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


class_alias(GoogleMapsPlacesV1AuthorAttribution::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1AuthorAttribution');
