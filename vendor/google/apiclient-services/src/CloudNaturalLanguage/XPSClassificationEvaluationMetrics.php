<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSClassificationEvaluationMetrics extends \Google\Collection
{
  protected $collection_key = 'confidenceMetricsEntries';
  
  public $auPrc;
  
  public $auRoc;
  
  public $baseAuPrc;
  protected $confidenceMetricsEntriesType = XPSConfidenceMetricsEntry::class;
  protected $confidenceMetricsEntriesDataType = 'array';
  protected $confusionMatrixType = XPSConfusionMatrix::class;
  protected $confusionMatrixDataType = '';
  
  public $evaluatedExamplesCount;
  
  public $logLoss;

  
  public function setAuPrc($auPrc)
  {
    $this->auPrc = $auPrc;
  }
  
  public function getAuPrc()
  {
    return $this->auPrc;
  }
  
  public function setAuRoc($auRoc)
  {
    $this->auRoc = $auRoc;
  }
  
  public function getAuRoc()
  {
    return $this->auRoc;
  }
  
  public function setBaseAuPrc($baseAuPrc)
  {
    $this->baseAuPrc = $baseAuPrc;
  }
  
  public function getBaseAuPrc()
  {
    return $this->baseAuPrc;
  }
  
  public function setConfidenceMetricsEntries($confidenceMetricsEntries)
  {
    $this->confidenceMetricsEntries = $confidenceMetricsEntries;
  }
  
  public function getConfidenceMetricsEntries()
  {
    return $this->confidenceMetricsEntries;
  }
  
  public function setConfusionMatrix(XPSConfusionMatrix $confusionMatrix)
  {
    $this->confusionMatrix = $confusionMatrix;
  }
  
  public function getConfusionMatrix()
  {
    return $this->confusionMatrix;
  }
  
  public function setEvaluatedExamplesCount($evaluatedExamplesCount)
  {
    $this->evaluatedExamplesCount = $evaluatedExamplesCount;
  }
  
  public function getEvaluatedExamplesCount()
  {
    return $this->evaluatedExamplesCount;
  }
  
  public function setLogLoss($logLoss)
  {
    $this->logLoss = $logLoss;
  }
  
  public function getLogLoss()
  {
    return $this->logLoss;
  }
}


class_alias(XPSClassificationEvaluationMetrics::class, 'Google_Service_CloudNaturalLanguage_XPSClassificationEvaluationMetrics');
