<?php


namespace Google\Service\Indexing;

class UrlNotificationMetadata extends \Google\Model
{
  protected $latestRemoveType = UrlNotification::class;
  protected $latestRemoveDataType = '';
  protected $latestUpdateType = UrlNotification::class;
  protected $latestUpdateDataType = '';
  
  public $url;

  
  public function setLatestRemove(UrlNotification $latestRemove)
  {
    $this->latestRemove = $latestRemove;
  }
  
  public function getLatestRemove()
  {
    return $this->latestRemove;
  }
  
  public function setLatestUpdate(UrlNotification $latestUpdate)
  {
    $this->latestUpdate = $latestUpdate;
  }
  
  public function getLatestUpdate()
  {
    return $this->latestUpdate;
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


class_alias(UrlNotificationMetadata::class, 'Google_Service_Indexing_UrlNotificationMetadata');
