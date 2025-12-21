<?php


namespace Google\Service\Monitoring;

class ListUptimeCheckIpsResponse extends \Google\Collection
{
  protected $collection_key = 'uptimeCheckIps';
  
  public $nextPageToken;
  protected $uptimeCheckIpsType = UptimeCheckIp::class;
  protected $uptimeCheckIpsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUptimeCheckIps($uptimeCheckIps)
  {
    $this->uptimeCheckIps = $uptimeCheckIps;
  }
  
  public function getUptimeCheckIps()
  {
    return $this->uptimeCheckIps;
  }
}


class_alias(ListUptimeCheckIpsResponse::class, 'Google_Service_Monitoring_ListUptimeCheckIpsResponse');
