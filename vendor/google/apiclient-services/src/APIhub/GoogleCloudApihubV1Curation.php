<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1Curation extends \Google\Collection
{
  
  public const LAST_EXECUTION_ERROR_CODE_ERROR_CODE_UNSPECIFIED = 'ERROR_CODE_UNSPECIFIED';
  
  public const LAST_EXECUTION_ERROR_CODE_INTERNAL_ERROR = 'INTERNAL_ERROR';
  
  public const LAST_EXECUTION_ERROR_CODE_UNAUTHORIZED = 'UNAUTHORIZED';
  
  public const LAST_EXECUTION_STATE_LAST_EXECUTION_STATE_UNSPECIFIED = 'LAST_EXECUTION_STATE_UNSPECIFIED';
  
  public const LAST_EXECUTION_STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const LAST_EXECUTION_STATE_FAILED = 'FAILED';
  protected $collection_key = 'pluginInstanceActions';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  protected $endpointType = GoogleCloudApihubV1Endpoint::class;
  protected $endpointDataType = '';
  
  public $lastExecutionErrorCode;
  
  public $lastExecutionErrorMessage;
  
  public $lastExecutionState;
  
  public $name;
  protected $pluginInstanceActionsType = GoogleCloudApihubV1PluginInstanceActionID::class;
  protected $pluginInstanceActionsDataType = 'array';
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEndpoint(GoogleCloudApihubV1Endpoint $endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
  
  public function setLastExecutionErrorCode($lastExecutionErrorCode)
  {
    $this->lastExecutionErrorCode = $lastExecutionErrorCode;
  }
  
  public function getLastExecutionErrorCode()
  {
    return $this->lastExecutionErrorCode;
  }
  
  public function setLastExecutionErrorMessage($lastExecutionErrorMessage)
  {
    $this->lastExecutionErrorMessage = $lastExecutionErrorMessage;
  }
  
  public function getLastExecutionErrorMessage()
  {
    return $this->lastExecutionErrorMessage;
  }
  
  public function setLastExecutionState($lastExecutionState)
  {
    $this->lastExecutionState = $lastExecutionState;
  }
  
  public function getLastExecutionState()
  {
    return $this->lastExecutionState;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPluginInstanceActions($pluginInstanceActions)
  {
    $this->pluginInstanceActions = $pluginInstanceActions;
  }
  
  public function getPluginInstanceActions()
  {
    return $this->pluginInstanceActions;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudApihubV1Curation::class, 'Google_Service_APIhub_GoogleCloudApihubV1Curation');
