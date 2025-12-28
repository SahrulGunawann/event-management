<?php


namespace Google\Service\MyBusinessBusinessInformation;

class PlaceInfo extends \Google\Model
{
  
  public $placeId;
  
  public $placeName;

  
  public function setPlaceId($placeId)
  {
    $this->placeId = $placeId;
  }
  
  public function getPlaceId()
  {
    return $this->placeId;
  }
  
  public function setPlaceName($placeName)
  {
    $this->placeName = $placeName;
  }
  
  public function getPlaceName()
  {
    return $this->placeName;
  }
}


class_alias(PlaceInfo::class, 'Google_Service_MyBusinessBusinessInformation_PlaceInfo');
