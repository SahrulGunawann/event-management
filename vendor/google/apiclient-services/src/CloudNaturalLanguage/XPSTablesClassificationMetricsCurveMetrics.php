<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTablesClassificationMetricsCurveMetrics extends \Google\Collection
{
  protected $collection_key = 'confidenceMetricsEntries';
  
  public $aucPr;
  
  public $aucRoc;
  protected $confidenceMetricsEntriesType = XPSTablesConfidenceMetricsEntry::class;
  protected $confidenceMetricsEntriesDataType = 'array';
  
  public $logLoss;
  
  public $positionThreshold;
  
  public $value;

  public function setAucPr($aucPr)
  {
    $this->aucPr = $aucPr;
  }
  public function getAucPr()
  {
    return $this->aucPr;
  }
  public function setAucRoc($aucRoc)
  {
    $this->aucRoc = $aucRoc;
  }
  public function getAucRoc()
  {
    return $this->aucRoc;
  }
  
  public function setConfidenceMetricsEntries($confidenceMetricsEntries)
  {
    $this->confidenceMetricsEntries = $confidenceMetricsEntries;
  }
  
  public function getConfidenceMetricsEntries()
  {
    return $this->confidenceMetricsEntries;
  }
  public function setLogLoss($logLoss)
  {
    $this->logLoss = $logLoss;
  }
  public function getLogLoss()
  {
    return $this->logLoss;
  }
  
  public function setPositionThreshold($positionThreshold)
  {
    $this->positionThreshold = $positionThreshold;
  }
  
  public function getPositionThreshold()
  {
    return $this->positionThreshold;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(XPSTablesClassificationMetricsCurveMetrics::class, 'Google_Service_CloudNaturalLanguage_XPSTablesClassificationMetricsCurveMetrics');
