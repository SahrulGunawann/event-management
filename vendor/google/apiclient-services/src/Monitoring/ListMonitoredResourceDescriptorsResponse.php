<?php


namespace Google\Service\Monitoring;

class ListMonitoredResourceDescriptorsResponse extends \Google\Collection
{
  protected $collection_key = 'resourceDescriptors';
  
  public $nextPageToken;
  protected $resourceDescriptorsType = MonitoredResourceDescriptor::class;
  protected $resourceDescriptorsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setResourceDescriptors($resourceDescriptors)
  {
    $this->resourceDescriptors = $resourceDescriptors;
  }
  
  public function getResourceDescriptors()
  {
    return $this->resourceDescriptors;
  }
}


class_alias(ListMonitoredResourceDescriptorsResponse::class, 'Google_Service_Monitoring_ListMonitoredResourceDescriptorsResponse');
