<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSVideoActionRecognitionEvaluationMetrics extends \Google\Collection
{
  protected $collection_key = 'videoActionMetricsEntries';
  
  public $evaluatedActionCount;
  protected $videoActionMetricsEntriesType = XPSVideoActionMetricsEntry::class;
  protected $videoActionMetricsEntriesDataType = 'array';

  
  public function setEvaluatedActionCount($evaluatedActionCount)
  {
    $this->evaluatedActionCount = $evaluatedActionCount;
  }
  
  public function getEvaluatedActionCount()
  {
    return $this->evaluatedActionCount;
  }
  
  public function setVideoActionMetricsEntries($videoActionMetricsEntries)
  {
    $this->videoActionMetricsEntries = $videoActionMetricsEntries;
  }
  
  public function getVideoActionMetricsEntries()
  {
    return $this->videoActionMetricsEntries;
  }
}


class_alias(XPSVideoActionRecognitionEvaluationMetrics::class, 'Google_Service_CloudNaturalLanguage_XPSVideoActionRecognitionEvaluationMetrics');
