<?php


namespace Google\Service\FirebaseCloudMessaging;

class WebpushFcmOptions extends \Google\Model
{
  
  public $analyticsLabel;
  
  public $link;

  
  public function setAnalyticsLabel($analyticsLabel)
  {
    $this->analyticsLabel = $analyticsLabel;
  }
  
  public function getAnalyticsLabel()
  {
    return $this->analyticsLabel;
  }
  
  public function setLink($link)
  {
    $this->link = $link;
  }
  
  public function getLink()
  {
    return $this->link;
  }
}


class_alias(WebpushFcmOptions::class, 'Google_Service_FirebaseCloudMessaging_WebpushFcmOptions');
