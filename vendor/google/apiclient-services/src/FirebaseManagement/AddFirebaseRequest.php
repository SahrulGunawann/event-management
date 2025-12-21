<?php


namespace Google\Service\FirebaseManagement;

class AddFirebaseRequest extends \Google\Model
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


class_alias(AddFirebaseRequest::class, 'Google_Service_FirebaseManagement_AddFirebaseRequest');
