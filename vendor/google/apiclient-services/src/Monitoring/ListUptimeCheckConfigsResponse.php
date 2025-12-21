<?php


namespace Google\Service\Monitoring;

class ListUptimeCheckConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'uptimeCheckConfigs';
  
  public $nextPageToken;
  
  public $totalSize;
  protected $uptimeCheckConfigsType = UptimeCheckConfig::class;
  protected $uptimeCheckConfigsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
  
  public function setUptimeCheckConfigs($uptimeCheckConfigs)
  {
    $this->uptimeCheckConfigs = $uptimeCheckConfigs;
  }
  
  public function getUptimeCheckConfigs()
  {
    return $this->uptimeCheckConfigs;
  }
}


class_alias(ListUptimeCheckConfigsResponse::class, 'Google_Service_Monitoring_ListUptimeCheckConfigsResponse');
