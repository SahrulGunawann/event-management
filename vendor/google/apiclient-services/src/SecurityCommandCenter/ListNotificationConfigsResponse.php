<?php


namespace Google\Service\SecurityCommandCenter;

class ListNotificationConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'notificationConfigs';
  
  public $nextPageToken;
  protected $notificationConfigsType = NotificationConfig::class;
  protected $notificationConfigsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setNotificationConfigs($notificationConfigs)
  {
    $this->notificationConfigs = $notificationConfigs;
  }
  
  public function getNotificationConfigs()
  {
    return $this->notificationConfigs;
  }
}


class_alias(ListNotificationConfigsResponse::class, 'Google_Service_SecurityCommandCenter_ListNotificationConfigsResponse');
