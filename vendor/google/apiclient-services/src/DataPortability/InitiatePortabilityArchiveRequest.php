<?php


namespace Google\Service\DataPortability;

class InitiatePortabilityArchiveRequest extends \Google\Collection
{
  protected $collection_key = 'resources';
  
  public $endTime;
  
  public $resources;
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(InitiatePortabilityArchiveRequest::class, 'Google_Service_DataPortability_InitiatePortabilityArchiveRequest');
