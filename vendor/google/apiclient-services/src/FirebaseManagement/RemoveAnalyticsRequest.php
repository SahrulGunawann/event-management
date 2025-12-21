<?php


namespace Google\Service\FirebaseManagement;

class RemoveAnalyticsRequest extends \Google\Model
{
  
  public $analyticsPropertyId;

  
  public function setAnalyticsPropertyId($analyticsPropertyId)
  {
    $this->analyticsPropertyId = $analyticsPropertyId;
  }
  
  public function getAnalyticsPropertyId()
  {
    return $this->analyticsPropertyId;
  }
}


class_alias(RemoveAnalyticsRequest::class, 'Google_Service_FirebaseManagement_RemoveAnalyticsRequest');
