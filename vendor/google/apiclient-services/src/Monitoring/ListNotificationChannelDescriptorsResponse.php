<?php


namespace Google\Service\Monitoring;

class ListNotificationChannelDescriptorsResponse extends \Google\Collection
{
  protected $collection_key = 'channelDescriptors';
  protected $channelDescriptorsType = NotificationChannelDescriptor::class;
  protected $channelDescriptorsDataType = 'array';
  
  public $nextPageToken;

  
  public function setChannelDescriptors($channelDescriptors)
  {
    $this->channelDescriptors = $channelDescriptors;
  }
  
  public function getChannelDescriptors()
  {
    return $this->channelDescriptors;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListNotificationChannelDescriptorsResponse::class, 'Google_Service_Monitoring_ListNotificationChannelDescriptorsResponse');
