<?php


namespace Google\Service\DataPortability;

class PortabilityArchiveState extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATE_COMPLETE = 'COMPLETE';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  protected $collection_key = 'urls';
  
  public $exportTime;
  
  public $name;
  
  public $startTime;
  
  public $state;
  
  public $urls;

  
  public function setExportTime($exportTime)
  {
    $this->exportTime = $exportTime;
  }
  
  public function getExportTime()
  {
    return $this->exportTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUrls($urls)
  {
    $this->urls = $urls;
  }
  
  public function getUrls()
  {
    return $this->urls;
  }
}


class_alias(PortabilityArchiveState::class, 'Google_Service_DataPortability_PortabilityArchiveState');
