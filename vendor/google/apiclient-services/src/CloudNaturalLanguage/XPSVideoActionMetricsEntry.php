<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSVideoActionMetricsEntry extends \Google\Collection
{
  protected $collection_key = 'confidenceMetricsEntries';
  protected $confidenceMetricsEntriesType = XPSVideoActionMetricsEntryConfidenceMetricsEntry::class;
  protected $confidenceMetricsEntriesDataType = 'array';
  
  public $meanAveragePrecision;
  
  public $precisionWindowLength;

  
  public function setConfidenceMetricsEntries($confidenceMetricsEntries)
  {
    $this->confidenceMetricsEntries = $confidenceMetricsEntries;
  }
  
  public function getConfidenceMetricsEntries()
  {
    return $this->confidenceMetricsEntries;
  }
  
  public function setMeanAveragePrecision($meanAveragePrecision)
  {
    $this->meanAveragePrecision = $meanAveragePrecision;
  }
  
  public function getMeanAveragePrecision()
  {
    return $this->meanAveragePrecision;
  }
  
  public function setPrecisionWindowLength($precisionWindowLength)
  {
    $this->precisionWindowLength = $precisionWindowLength;
  }
  
  public function getPrecisionWindowLength()
  {
    return $this->precisionWindowLength;
  }
}


class_alias(XPSVideoActionMetricsEntry::class, 'Google_Service_CloudNaturalLanguage_XPSVideoActionMetricsEntry');
