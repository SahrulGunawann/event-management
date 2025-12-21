<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSImageSegmentationEvaluationMetrics extends \Google\Collection
{
  protected $collection_key = 'confidenceMetricsEntries';
  protected $confidenceMetricsEntriesType = XPSImageSegmentationEvaluationMetricsConfidenceMetricsEntry::class;
  protected $confidenceMetricsEntriesDataType = 'array';

  
  public function setConfidenceMetricsEntries($confidenceMetricsEntries)
  {
    $this->confidenceMetricsEntries = $confidenceMetricsEntries;
  }
  
  public function getConfidenceMetricsEntries()
  {
    return $this->confidenceMetricsEntries;
  }
}


class_alias(XPSImageSegmentationEvaluationMetrics::class, 'Google_Service_CloudNaturalLanguage_XPSImageSegmentationEvaluationMetrics');
