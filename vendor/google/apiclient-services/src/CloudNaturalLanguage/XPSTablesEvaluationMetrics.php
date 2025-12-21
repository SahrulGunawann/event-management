<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTablesEvaluationMetrics extends \Google\Model
{
  protected $classificationMetricsType = XPSTablesClassificationMetrics::class;
  protected $classificationMetricsDataType = '';
  protected $regressionMetricsType = XPSTablesRegressionMetrics::class;
  protected $regressionMetricsDataType = '';

  
  public function setClassificationMetrics(XPSTablesClassificationMetrics $classificationMetrics)
  {
    $this->classificationMetrics = $classificationMetrics;
  }
  
  public function getClassificationMetrics()
  {
    return $this->classificationMetrics;
  }
  
  public function setRegressionMetrics(XPSTablesRegressionMetrics $regressionMetrics)
  {
    $this->regressionMetrics = $regressionMetrics;
  }
  
  public function getRegressionMetrics()
  {
    return $this->regressionMetrics;
  }
}


class_alias(XPSTablesEvaluationMetrics::class, 'Google_Service_CloudNaturalLanguage_XPSTablesEvaluationMetrics');
