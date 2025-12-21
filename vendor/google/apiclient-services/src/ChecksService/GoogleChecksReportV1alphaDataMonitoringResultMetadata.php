<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaDataMonitoringResultMetadata extends \Google\Collection
{
  protected $collection_key = 'badges';
  
  public $badges;
  
  public $firstDetectedTime;
  
  public $lastDetectedAppVersion;
  
  public $lastDetectedTime;

  
  public function setBadges($badges)
  {
    $this->badges = $badges;
  }
  
  public function getBadges()
  {
    return $this->badges;
  }
  
  public function setFirstDetectedTime($firstDetectedTime)
  {
    $this->firstDetectedTime = $firstDetectedTime;
  }
  
  public function getFirstDetectedTime()
  {
    return $this->firstDetectedTime;
  }
  
  public function setLastDetectedAppVersion($lastDetectedAppVersion)
  {
    $this->lastDetectedAppVersion = $lastDetectedAppVersion;
  }
  
  public function getLastDetectedAppVersion()
  {
    return $this->lastDetectedAppVersion;
  }
  
  public function setLastDetectedTime($lastDetectedTime)
  {
    $this->lastDetectedTime = $lastDetectedTime;
  }
  
  public function getLastDetectedTime()
  {
    return $this->lastDetectedTime;
  }
}


class_alias(GoogleChecksReportV1alphaDataMonitoringResultMetadata::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaDataMonitoringResultMetadata');
