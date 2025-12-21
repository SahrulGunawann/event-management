<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSBoundingBoxMetricsEntry extends \Google\Collection
{
  protected $collection_key = 'confidenceMetricsEntries';
  protected $confidenceMetricsEntriesType = XPSBoundingBoxMetricsEntryConfidenceMetricsEntry::class;
  protected $confidenceMetricsEntriesDataType = 'array';
  
  public $iouThreshold;
  
  public $meanAveragePrecision;

  
  public function setConfidenceMetricsEntries($confidenceMetricsEntries)
  {
    $this->confidenceMetricsEntries = $confidenceMetricsEntries;
  }
  
  public function getConfidenceMetricsEntries()
  {
    return $this->confidenceMetricsEntries;
  }
  
  public function setIouThreshold($iouThreshold)
  {
    $this->iouThreshold = $iouThreshold;
  }
  
  public function getIouThreshold()
  {
    return $this->iouThreshold;
  }
  
  public function setMeanAveragePrecision($meanAveragePrecision)
  {
    $this->meanAveragePrecision = $meanAveragePrecision;
  }
  
  public function getMeanAveragePrecision()
  {
    return $this->meanAveragePrecision;
  }
}


class_alias(XPSBoundingBoxMetricsEntry::class, 'Google_Service_CloudNaturalLanguage_XPSBoundingBoxMetricsEntry');
