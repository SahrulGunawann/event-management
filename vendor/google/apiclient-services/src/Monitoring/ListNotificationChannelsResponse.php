<?php


namespace Google\Service\Monitoring;

class ListNotificationChannelsResponse extends \Google\Collection
{
  protected $collection_key = 'notificationChannels';
  
  public $nextPageToken;
  protected $notificationChannelsType = NotificationChannel::class;
  protected $notificationChannelsDataType = 'array';
  
  public $totalSize;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setNotificationChannels($notificationChannels)
  {
    $this->notificationChannels = $notificationChannels;
  }
  
  public function getNotificationChannels()
  {
    return $this->notificationChannels;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
}


class_alias(ListNotificationChannelsResponse::class, 'Google_Service_Monitoring_ListNotificationChannelsResponse');
