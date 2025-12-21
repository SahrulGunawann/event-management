<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSEvaluationMetricsSet extends \Google\Collection
{
  protected $collection_key = 'evaluationMetrics';
  protected $evaluationMetricsType = XPSEvaluationMetrics::class;
  protected $evaluationMetricsDataType = 'array';
  protected $fileSpecType = XPSFileSpec::class;
  protected $fileSpecDataType = '';
  
  public $numEvaluationMetrics;

  
  public function setEvaluationMetrics($evaluationMetrics)
  {
    $this->evaluationMetrics = $evaluationMetrics;
  }
  
  public function getEvaluationMetrics()
  {
    return $this->evaluationMetrics;
  }
  
  public function setFileSpec(XPSFileSpec $fileSpec)
  {
    $this->fileSpec = $fileSpec;
  }
  
  public function getFileSpec()
  {
    return $this->fileSpec;
  }
  
  public function setNumEvaluationMetrics($numEvaluationMetrics)
  {
    $this->numEvaluationMetrics = $numEvaluationMetrics;
  }
  
  public function getNumEvaluationMetrics()
  {
    return $this->numEvaluationMetrics;
  }
}


class_alias(XPSEvaluationMetricsSet::class, 'Google_Service_CloudNaturalLanguage_XPSEvaluationMetricsSet');
