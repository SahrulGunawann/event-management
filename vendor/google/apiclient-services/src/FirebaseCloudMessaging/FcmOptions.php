<?php


namespace Google\Service\FirebaseCloudMessaging;

class FcmOptions extends \Google\Model
{
  
  public $analyticsLabel;

  
  public function setAnalyticsLabel($analyticsLabel)
  {
    $this->analyticsLabel = $analyticsLabel;
  }
  
  public function getAnalyticsLabel()
  {
    return $this->analyticsLabel;
  }
}


class_alias(FcmOptions::class, 'Google_Service_FirebaseCloudMessaging_FcmOptions');
