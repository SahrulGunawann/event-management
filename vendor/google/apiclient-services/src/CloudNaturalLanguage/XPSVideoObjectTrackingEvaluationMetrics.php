<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSVideoObjectTrackingEvaluationMetrics extends \Google\Collection
{
  protected $collection_key = 'trackMetricsEntries';
  
  public $boundingBoxMeanAveragePrecision;
  protected $boundingBoxMetricsEntriesType = XPSBoundingBoxMetricsEntry::class;
  protected $boundingBoxMetricsEntriesDataType = 'array';
  
  public $evaluatedBoundingboxCount;
  
  public $evaluatedFrameCount;
  
  public $evaluatedTrackCount;
  
  public $trackMeanAveragePrecision;
  
  public $trackMeanBoundingBoxIou;
  
  public $trackMeanMismatchRate;
  protected $trackMetricsEntriesType = XPSTrackMetricsEntry::class;
  protected $trackMetricsEntriesDataType = 'array';

  
  public function setBoundingBoxMeanAveragePrecision($boundingBoxMeanAveragePrecision)
  {
    $this->boundingBoxMeanAveragePrecision = $boundingBoxMeanAveragePrecision;
  }
  
  public function getBoundingBoxMeanAveragePrecision()
  {
    return $this->boundingBoxMeanAveragePrecision;
  }
  
  public function setBoundingBoxMetricsEntries($boundingBoxMetricsEntries)
  {
    $this->boundingBoxMetricsEntries = $boundingBoxMetricsEntries;
  }
  
  public function getBoundingBoxMetricsEntries()
  {
    return $this->boundingBoxMetricsEntries;
  }
  
  public function setEvaluatedBoundingboxCount($evaluatedBoundingboxCount)
  {
    $this->evaluatedBoundingboxCount = $evaluatedBoundingboxCount;
  }
  
  public function getEvaluatedBoundingboxCount()
  {
    return $this->evaluatedBoundingboxCount;
  }
  
  public function setEvaluatedFrameCount($evaluatedFrameCount)
  {
    $this->evaluatedFrameCount = $evaluatedFrameCount;
  }
  
  public function getEvaluatedFrameCount()
  {
    return $this->evaluatedFrameCount;
  }
  
  public function setEvaluatedTrackCount($evaluatedTrackCount)
  {
    $this->evaluatedTrackCount = $evaluatedTrackCount;
  }
  
  public function getEvaluatedTrackCount()
  {
    return $this->evaluatedTrackCount;
  }
  
  public function setTrackMeanAveragePrecision($trackMeanAveragePrecision)
  {
    $this->trackMeanAveragePrecision = $trackMeanAveragePrecision;
  }
  
  public function getTrackMeanAveragePrecision()
  {
    return $this->trackMeanAveragePrecision;
  }
  
  public function setTrackMeanBoundingBoxIou($trackMeanBoundingBoxIou)
  {
    $this->trackMeanBoundingBoxIou = $trackMeanBoundingBoxIou;
  }
  
  public function getTrackMeanBoundingBoxIou()
  {
    return $this->trackMeanBoundingBoxIou;
  }
  
  public function setTrackMeanMismatchRate($trackMeanMismatchRate)
  {
    $this->trackMeanMismatchRate = $trackMeanMismatchRate;
  }
  
  public function getTrackMeanMismatchRate()
  {
    return $this->trackMeanMismatchRate;
  }
  
  public function setTrackMetricsEntries($trackMetricsEntries)
  {
    $this->trackMetricsEntries = $trackMetricsEntries;
  }
  
  public function getTrackMetricsEntries()
  {
    return $this->trackMetricsEntries;
  }
}


class_alias(XPSVideoObjectTrackingEvaluationMetrics::class, 'Google_Service_CloudNaturalLanguage_XPSVideoObjectTrackingEvaluationMetrics');
