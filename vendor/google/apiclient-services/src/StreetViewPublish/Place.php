<?php


namespace Google\Service\StreetViewPublish;

class Place extends \Google\Model
{
  
  public $languageCode;
  
  public $name;
  
  public $placeId;

  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPlaceId($placeId)
  {
    $this->placeId = $placeId;
  }
  
  public function getPlaceId()
  {
    return $this->placeId;
  }
}


class_alias(Place::class, 'Google_Service_StreetViewPublish_Place');
