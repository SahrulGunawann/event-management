<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1PhotoMedia extends \Google\Model
{
  
  public $name;
  
  public $photoUri;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPhotoUri($photoUri)
  {
    $this->photoUri = $photoUri;
  }
  
  public function getPhotoUri()
  {
    return $this->photoUri;
  }
}


class_alias(GoogleMapsPlacesV1PhotoMedia::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1PhotoMedia');
