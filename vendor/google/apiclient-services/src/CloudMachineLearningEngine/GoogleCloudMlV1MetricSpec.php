<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1MetricSpec extends \Google\Model
{
  
  public const NAME_METRIC_NAME_UNSPECIFIED = 'METRIC_NAME_UNSPECIFIED';
  
  public const NAME_CPU_USAGE = 'CPU_USAGE';
  
  public const NAME_GPU_DUTY_CYCLE = 'GPU_DUTY_CYCLE';
  
  public $name;
  
  public $target;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTarget($target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
}


class_alias(GoogleCloudMlV1MetricSpec::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1MetricSpec');
