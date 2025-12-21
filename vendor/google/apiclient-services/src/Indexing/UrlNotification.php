<?php


namespace Google\Service\Indexing;

class UrlNotification extends \Google\Model
{
  
  public const TYPE_URL_NOTIFICATION_TYPE_UNSPECIFIED = 'URL_NOTIFICATION_TYPE_UNSPECIFIED';
  
  public const TYPE_URL_UPDATED = 'URL_UPDATED';
  
  public const TYPE_URL_DELETED = 'URL_DELETED';
  
  public $notifyTime;
  
  public $type;
  
  public $url;

  
  public function setNotifyTime($notifyTime)
  {
    $this->notifyTime = $notifyTime;
  }
  
  public function getNotifyTime()
  {
    return $this->notifyTime;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(UrlNotification::class, 'Google_Service_Indexing_UrlNotification');
