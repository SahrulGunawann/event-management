<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1CanaryEvaluationMetricLabels extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "instanceId" => "instance_id",
  ];
  
  public $env;
  
  public $instanceId;
  
  public $location;

  
  public function setEnv($env)
  {
    $this->env = $env;
  }
  
  public function getEnv()
  {
    return $this->env;
  }
  
  public function setInstanceId($instanceId)
  {
    $this->instanceId = $instanceId;
  }
  
  public function getInstanceId()
  {
    return $this->instanceId;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
}


class_alias(GoogleCloudApigeeV1CanaryEvaluationMetricLabels::class, 'Google_Service_Apigee_GoogleCloudApigeeV1CanaryEvaluationMetricLabels');
