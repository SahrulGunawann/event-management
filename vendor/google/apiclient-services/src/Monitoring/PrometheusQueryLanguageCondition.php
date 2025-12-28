<?php


namespace Google\Service\Monitoring;

class PrometheusQueryLanguageCondition extends \Google\Model
{
  
  public $alertRule;
  
  public $disableMetricValidation;
  
  public $duration;
  
  public $evaluationInterval;
  
  public $labels;
  
  public $query;
  
  public $ruleGroup;

  
  public function setAlertRule($alertRule)
  {
    $this->alertRule = $alertRule;
  }
  
  public function getAlertRule()
  {
    return $this->alertRule;
  }
  
  public function setDisableMetricValidation($disableMetricValidation)
  {
    $this->disableMetricValidation = $disableMetricValidation;
  }
  
  public function getDisableMetricValidation()
  {
    return $this->disableMetricValidation;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setEvaluationInterval($evaluationInterval)
  {
    $this->evaluationInterval = $evaluationInterval;
  }
  
  public function getEvaluationInterval()
  {
    return $this->evaluationInterval;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setRuleGroup($ruleGroup)
  {
    $this->ruleGroup = $ruleGroup;
  }
  
  public function getRuleGroup()
  {
    return $this->ruleGroup;
  }
}


class_alias(PrometheusQueryLanguageCondition::class, 'Google_Service_Monitoring_PrometheusQueryLanguageCondition');
