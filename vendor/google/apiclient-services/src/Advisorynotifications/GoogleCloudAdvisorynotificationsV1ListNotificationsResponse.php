<?php


namespace Google\Service\Advisorynotifications;

class GoogleCloudAdvisorynotificationsV1ListNotificationsResponse extends \Google\Collection
{
  protected $collection_key = 'notifications';
  
  public $nextPageToken;
  protected $notificationsType = GoogleCloudAdvisorynotificationsV1Notification::class;
  protected $notificationsDataType = 'array';
  
  public $totalSize;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setNotifications($notifications)
  {
    $this->notifications = $notifications;
  }
  
  public function getNotifications()
  {
    return $this->notifications;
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


class_alias(GoogleCloudAdvisorynotificationsV1ListNotificationsResponse::class, 'Google_Service_Advisorynotifications_GoogleCloudAdvisorynotificationsV1ListNotificationsResponse');
