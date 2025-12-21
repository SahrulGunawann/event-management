<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityReportMetadata extends \Google\Collection
{
  protected $collection_key = 'metrics';
  
  public $dimensions;
  
  public $endTimestamp;
  
  public $metrics;
  
  public $mimeType;
  
  public $startTimestamp;
  
  public $timeUnit;

  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  
  public function setEndTimestamp($endTimestamp)
  {
    $this->endTimestamp = $endTimestamp;
  }
  
  public function getEndTimestamp()
  {
    return $this->endTimestamp;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setStartTimestamp($startTimestamp)
  {
    $this->startTimestamp = $startTimestamp;
  }
  
  public function getStartTimestamp()
  {
    return $this->startTimestamp;
  }
  
  public function setTimeUnit($timeUnit)
  {
    $this->timeUnit = $timeUnit;
  }
  
  public function getTimeUnit()
  {
    return $this->timeUnit;
  }
}


class_alias(GoogleCloudApigeeV1SecurityReportMetadata::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityReportMetadata');
