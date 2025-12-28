<?php


namespace Google\Service\FirebaseManagement;

class AnalyticsProperty extends \Google\Model
{
  
  public $analyticsAccountId;
  
  public $displayName;
  
  public $id;

  
  public function setAnalyticsAccountId($analyticsAccountId)
  {
    $this->analyticsAccountId = $analyticsAccountId;
  }
  
  public function getAnalyticsAccountId()
  {
    return $this->analyticsAccountId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(AnalyticsProperty::class, 'Google_Service_FirebaseManagement_AnalyticsProperty');
