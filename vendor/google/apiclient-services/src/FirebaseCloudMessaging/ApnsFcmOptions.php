<?php


namespace Google\Service\FirebaseCloudMessaging;

class ApnsFcmOptions extends \Google\Model
{
  
  public $analyticsLabel;
  
  public $image;

  
  public function setAnalyticsLabel($analyticsLabel)
  {
    $this->analyticsLabel = $analyticsLabel;
  }
  
  public function getAnalyticsLabel()
  {
    return $this->analyticsLabel;
  }
  
  public function setImage($image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
}


class_alias(ApnsFcmOptions::class, 'Google_Service_FirebaseCloudMessaging_ApnsFcmOptions');
