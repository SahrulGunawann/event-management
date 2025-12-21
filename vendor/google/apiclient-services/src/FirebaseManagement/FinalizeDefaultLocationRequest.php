<?php


namespace Google\Service\FirebaseManagement;

class FinalizeDefaultLocationRequest extends \Google\Model
{
  
  public $locationId;

  
  public function setLocationId($locationId)
  {
    $this->locationId = $locationId;
  }
  
  public function getLocationId()
  {
    return $this->locationId;
  }
}


class_alias(FinalizeDefaultLocationRequest::class, 'Google_Service_FirebaseManagement_FinalizeDefaultLocationRequest');
