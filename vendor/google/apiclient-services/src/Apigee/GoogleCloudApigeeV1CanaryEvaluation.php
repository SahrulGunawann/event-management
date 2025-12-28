<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1CanaryEvaluation extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const VERDICT_VERDICT_UNSPECIFIED = 'VERDICT_UNSPECIFIED';
  
  public const VERDICT_NONE = 'NONE';
  
  public const VERDICT_FAIL = 'FAIL';
  
  public const VERDICT_PASS = 'PASS';
  
  public $control;
  
  public $createTime;
  
  public $endTime;
  protected $metricLabelsType = GoogleCloudApigeeV1CanaryEvaluationMetricLabels::class;
  protected $metricLabelsDataType = '';
  
  public $name;
  
  public $startTime;
  
  public $state;
  
  public $treatment;
  
  public $verdict;

  
  public function setControl($control)
  {
    $this->control = $control;
  }
  
  public function getControl()
  {
    return $this->control;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setMetricLabels(GoogleCloudApigeeV1CanaryEvaluationMetricLabels $metricLabels)
  {
    $this->metricLabels = $metricLabels;
  }
  
  public function getMetricLabels()
  {
    return $this->metricLabels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTreatment($treatment)
  {
    $this->treatment = $treatment;
  }
  
  public function getTreatment()
  {
    return $this->treatment;
  }
  
  public function setVerdict($verdict)
  {
    $this->verdict = $verdict;
  }
  
  public function getVerdict()
  {
    return $this->verdict;
  }
}


class_alias(GoogleCloudApigeeV1CanaryEvaluation::class, 'Google_Service_Apigee_GoogleCloudApigeeV1CanaryEvaluation');
