<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTrackMetricsEntry extends \Google\Collection
{
  protected $collection_key = 'confidenceMetricsEntries';
  protected $confidenceMetricsEntriesType = XPSTrackMetricsEntryConfidenceMetricsEntry::class;
  protected $confidenceMetricsEntriesDataType = 'array';
  
  public $iouThreshold;
  
  public $meanBoundingBoxIou;
  
  public $meanMismatchRate;
  
  public $meanTrackingAveragePrecision;

  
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
  
  public function setMeanBoundingBoxIou($meanBoundingBoxIou)
  {
    $this->meanBoundingBoxIou = $meanBoundingBoxIou;
  }
  
  public function getMeanBoundingBoxIou()
  {
    return $this->meanBoundingBoxIou;
  }
  
  public function setMeanMismatchRate($meanMismatchRate)
  {
    $this->meanMismatchRate = $meanMismatchRate;
  }
  
  public function getMeanMismatchRate()
  {
    return $this->meanMismatchRate;
  }
  
  public function setMeanTrackingAveragePrecision($meanTrackingAveragePrecision)
  {
    $this->meanTrackingAveragePrecision = $meanTrackingAveragePrecision;
  }
  
  public function getMeanTrackingAveragePrecision()
  {
    return $this->meanTrackingAveragePrecision;
  }
}


class_alias(XPSTrackMetricsEntry::class, 'Google_Service_CloudNaturalLanguage_XPSTrackMetricsEntry');
