<?php


namespace Google\Service\GKEHub;

class FleetObservabilityFleetObservabilityBaseFeatureState extends \Google\Collection
{
  protected $collection_key = 'errors';
  
  public $code;
  protected $errorsType = FleetObservabilityFeatureError::class;
  protected $errorsDataType = 'array';

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
}


class_alias(FleetObservabilityFleetObservabilityBaseFeatureState::class, 'Google_Service_GKEHub_FleetObservabilityFleetObservabilityBaseFeatureState');
