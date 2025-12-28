<?php


namespace Google\Service\ServiceConsumerManagement;

class MetricDescriptorMetadata extends \Google\Collection
{
  
  public const LAUNCH_STAGE_LAUNCH_STAGE_UNSPECIFIED = 'LAUNCH_STAGE_UNSPECIFIED';
  
  public const LAUNCH_STAGE_UNIMPLEMENTED = 'UNIMPLEMENTED';
  
  public const LAUNCH_STAGE_PRELAUNCH = 'PRELAUNCH';
  
  public const LAUNCH_STAGE_EARLY_ACCESS = 'EARLY_ACCESS';
  
  public const LAUNCH_STAGE_ALPHA = 'ALPHA';
  
  public const LAUNCH_STAGE_BETA = 'BETA';
  
  public const LAUNCH_STAGE_GA = 'GA';
  
  public const LAUNCH_STAGE_DEPRECATED = 'DEPRECATED';
  protected $collection_key = 'timeSeriesResourceHierarchyLevel';
  
  public $ingestDelay;
  
  public $launchStage;
  
  public $samplePeriod;
  
  public $timeSeriesResourceHierarchyLevel;

  
  public function setIngestDelay($ingestDelay)
  {
    $this->ingestDelay = $ingestDelay;
  }
  
  public function getIngestDelay()
  {
    return $this->ingestDelay;
  }
  
  public function setLaunchStage($launchStage)
  {
    $this->launchStage = $launchStage;
  }
  
  public function getLaunchStage()
  {
    return $this->launchStage;
  }
  
  public function setSamplePeriod($samplePeriod)
  {
    $this->samplePeriod = $samplePeriod;
  }
  
  public function getSamplePeriod()
  {
    return $this->samplePeriod;
  }
  
  public function setTimeSeriesResourceHierarchyLevel($timeSeriesResourceHierarchyLevel)
  {
    $this->timeSeriesResourceHierarchyLevel = $timeSeriesResourceHierarchyLevel;
  }
  
  public function getTimeSeriesResourceHierarchyLevel()
  {
    return $this->timeSeriesResourceHierarchyLevel;
  }
}


class_alias(MetricDescriptorMetadata::class, 'Google_Service_ServiceConsumerManagement_MetricDescriptorMetadata');
