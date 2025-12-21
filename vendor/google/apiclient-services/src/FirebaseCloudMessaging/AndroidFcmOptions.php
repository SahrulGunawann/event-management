<?php


namespace Google\Service\FirebaseCloudMessaging;

class AndroidFcmOptions extends \Google\Model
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


class_alias(AndroidFcmOptions::class, 'Google_Service_FirebaseCloudMessaging_AndroidFcmOptions');
