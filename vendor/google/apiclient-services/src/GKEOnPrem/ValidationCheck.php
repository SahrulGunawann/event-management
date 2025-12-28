<?php


namespace Google\Service\GKEOnPrem;

class ValidationCheck extends \Google\Model
{
  
  public const OPTION_OPTIONS_UNSPECIFIED = 'OPTIONS_UNSPECIFIED';
  
  public const OPTION_SKIP_VALIDATION_CHECK_BLOCKING = 'SKIP_VALIDATION_CHECK_BLOCKING';
  
  public const OPTION_SKIP_VALIDATION_ALL = 'SKIP_VALIDATION_ALL';
  
  public const SCENARIO_SCENARIO_UNSPECIFIED = 'SCENARIO_UNSPECIFIED';
  
  public const SCENARIO_CREATE = 'CREATE';
  
  public const SCENARIO_UPDATE = 'UPDATE';
  
  public $option;
  
  public $scenario;
  protected $statusType = ValidationCheckStatus::class;
  protected $statusDataType = '';

  
  public function setOption($option)
  {
    $this->option = $option;
  }
  
  public function getOption()
  {
    return $this->option;
  }
  
  public function setScenario($scenario)
  {
    $this->scenario = $scenario;
  }
  
  public function getScenario()
  {
    return $this->scenario;
  }
  
  public function setStatus(ValidationCheckStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(ValidationCheck::class, 'Google_Service_GKEOnPrem_ValidationCheck');
