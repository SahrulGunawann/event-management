<?php


namespace Google\Service\WorkloadManager;

class AgentStatusServiceStatus extends \Google\Collection
{
  
  public const FULLY_FUNCTIONAL_UNSPECIFIED_STATE = 'UNSPECIFIED_STATE';
  
  public const FULLY_FUNCTIONAL_SUCCESS_STATE = 'SUCCESS_STATE';
  
  public const FULLY_FUNCTIONAL_FAILURE_STATE = 'FAILURE_STATE';
  
  public const FULLY_FUNCTIONAL_ERROR_STATE = 'ERROR_STATE';
  
  public const STATE_UNSPECIFIED_STATE = 'UNSPECIFIED_STATE';
  
  public const STATE_SUCCESS_STATE = 'SUCCESS_STATE';
  
  public const STATE_FAILURE_STATE = 'FAILURE_STATE';
  
  public const STATE_ERROR_STATE = 'ERROR_STATE';
  protected $collection_key = 'iamPermissions';
  protected $configValuesType = AgentStatusConfigValue::class;
  protected $configValuesDataType = 'array';
  
  public $errorMessage;
  
  public $fullyFunctional;
  protected $iamPermissionsType = AgentStatusIAMPermission::class;
  protected $iamPermissionsDataType = 'array';
  
  public $name;
  
  public $state;
  
  public $unspecifiedStateMessage;

  
  public function setConfigValues($configValues)
  {
    $this->configValues = $configValues;
  }
  
  public function getConfigValues()
  {
    return $this->configValues;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setFullyFunctional($fullyFunctional)
  {
    $this->fullyFunctional = $fullyFunctional;
  }
  
  public function getFullyFunctional()
  {
    return $this->fullyFunctional;
  }
  
  public function setIamPermissions($iamPermissions)
  {
    $this->iamPermissions = $iamPermissions;
  }
  
  public function getIamPermissions()
  {
    return $this->iamPermissions;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUnspecifiedStateMessage($unspecifiedStateMessage)
  {
    $this->unspecifiedStateMessage = $unspecifiedStateMessage;
  }
  
  public function getUnspecifiedStateMessage()
  {
    return $this->unspecifiedStateMessage;
  }
}


class_alias(AgentStatusServiceStatus::class, 'Google_Service_WorkloadManager_AgentStatusServiceStatus');
