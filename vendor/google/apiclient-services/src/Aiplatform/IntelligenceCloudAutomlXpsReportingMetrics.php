<?php


namespace Google\Service\Aiplatform;

class IntelligenceCloudAutomlXpsReportingMetrics extends \Google\Collection
{
  protected $collection_key = 'metricEntries';
  
  public $effectiveTrainingDuration;
  protected $metricEntriesType = IntelligenceCloudAutomlXpsMetricEntry::class;
  protected $metricEntriesDataType = 'array';

  
  public function setEffectiveTrainingDuration($effectiveTrainingDuration)
  {
    $this->effectiveTrainingDuration = $effectiveTrainingDuration;
  }
  
  public function getEffectiveTrainingDuration()
  {
    return $this->effectiveTrainingDuration;
  }
  
  public function setMetricEntries($metricEntries)
  {
    $this->metricEntries = $metricEntries;
  }
  
  public function getMetricEntries()
  {
    return $this->metricEntries;
  }
}


class_alias(IntelligenceCloudAutomlXpsReportingMetrics::class, 'Google_Service_Aiplatform_IntelligenceCloudAutomlXpsReportingMetrics');
