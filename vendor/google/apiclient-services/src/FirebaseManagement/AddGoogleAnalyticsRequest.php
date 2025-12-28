<?php


namespace Google\Service\FirebaseManagement;

class AddGoogleAnalyticsRequest extends \Google\Model
{
  
  public $analyticsAccountId;
  
  public $analyticsPropertyId;

  
  public function setAnalyticsAccountId($analyticsAccountId)
  {
    $this->analyticsAccountId = $analyticsAccountId;
  }
  
  public function getAnalyticsAccountId()
  {
    return $this->analyticsAccountId;
  }
  
  public function setAnalyticsPropertyId($analyticsPropertyId)
  {
    $this->analyticsPropertyId = $analyticsPropertyId;
  }
  
  public function getAnalyticsPropertyId()
  {
    return $this->analyticsPropertyId;
  }
}


class_alias(AddGoogleAnalyticsRequest::class, 'Google_Service_FirebaseManagement_AddGoogleAnalyticsRequest');
