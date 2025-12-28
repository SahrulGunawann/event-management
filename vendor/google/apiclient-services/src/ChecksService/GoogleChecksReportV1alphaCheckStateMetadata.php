<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaCheckStateMetadata extends \Google\Collection
{
  protected $collection_key = 'badges';
  
  public $badges;
  
  public $firstFailingTime;
  
  public $lastFailingTime;

  
  public function setBadges($badges)
  {
    $this->badges = $badges;
  }
  
  public function getBadges()
  {
    return $this->badges;
  }
  
  public function setFirstFailingTime($firstFailingTime)
  {
    $this->firstFailingTime = $firstFailingTime;
  }
  
  public function getFirstFailingTime()
  {
    return $this->firstFailingTime;
  }
  
  public function setLastFailingTime($lastFailingTime)
  {
    $this->lastFailingTime = $lastFailingTime;
  }
  
  public function getLastFailingTime()
  {
    return $this->lastFailingTime;
  }
}


class_alias(GoogleChecksReportV1alphaCheckStateMetadata::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaCheckStateMetadata');
