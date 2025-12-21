<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSReportingMetrics extends \Google\Collection
{
  protected $collection_key = 'metricEntries';
  
  public $effectiveTrainingDuration;
  protected $metricEntriesType = XPSMetricEntry::class;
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


class_alias(XPSReportingMetrics::class, 'Google_Service_CloudNaturalLanguage_XPSReportingMetrics');
