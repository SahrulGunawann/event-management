<?php


namespace Google\Service\MyBusinessBusinessInformation;

class AssociateLocationRequest extends \Google\Model
{
  
  public $placeId;

  
  public function setPlaceId($placeId)
  {
    $this->placeId = $placeId;
  }
  
  public function getPlaceId()
  {
    return $this->placeId;
  }
}


class_alias(AssociateLocationRequest::class, 'Google_Service_MyBusinessBusinessInformation_AssociateLocationRequest');
