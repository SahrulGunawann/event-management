<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSSpeechEvaluationMetrics extends \Google\Collection
{
  protected $collection_key = 'subModelEvaluationMetrics';
  protected $subModelEvaluationMetricsType = XPSSpeechEvaluationMetricsSubModelEvaluationMetric::class;
  protected $subModelEvaluationMetricsDataType = 'array';

  
  public function setSubModelEvaluationMetrics($subModelEvaluationMetrics)
  {
    $this->subModelEvaluationMetrics = $subModelEvaluationMetrics;
  }
  
  public function getSubModelEvaluationMetrics()
  {
    return $this->subModelEvaluationMetrics;
  }
}


class_alias(XPSSpeechEvaluationMetrics::class, 'Google_Service_CloudNaturalLanguage_XPSSpeechEvaluationMetrics');
