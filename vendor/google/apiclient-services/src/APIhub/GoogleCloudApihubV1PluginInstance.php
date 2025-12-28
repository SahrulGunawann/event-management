<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1PluginInstance extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_APPLYING_CONFIG = 'APPLYING_CONFIG';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_DELETING = 'DELETING';
  protected $collection_key = 'actions';
  protected $actionsType = GoogleCloudApihubV1PluginInstanceAction::class;
  protected $actionsDataType = 'array';
  protected $additionalConfigType = GoogleCloudApihubV1ConfigVariable::class;
  protected $additionalConfigDataType = 'map';
  protected $authConfigType = GoogleCloudApihubV1AuthConfig::class;
  protected $authConfigDataType = '';
  
  public $createTime;
  
  public $displayName;
  
  public $errorMessage;
  
  public $name;
  protected $sourceEnvironmentsConfigType = GoogleCloudApihubV1SourceEnvironment::class;
  protected $sourceEnvironmentsConfigDataType = 'map';
  
  public $sourceProjectId;
  
  public $state;
  
  public $updateTime;

  
  public function setActions($actions)
  {
    $this->actions = $actions;
  }
  
  public function getActions()
  {
    return $this->actions;
  }
  
  public function setAdditionalConfig($additionalConfig)
  {
    $this->additionalConfig = $additionalConfig;
  }
  
  public function getAdditionalConfig()
  {
    return $this->additionalConfig;
  }
  
  public function setAuthConfig(GoogleCloudApihubV1AuthConfig $authConfig)
  {
    $this->authConfig = $authConfig;
  }
  
  public function getAuthConfig()
  {
    return $this->authConfig;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSourceEnvironmentsConfig($sourceEnvironmentsConfig)
  {
    $this->sourceEnvironmentsConfig = $sourceEnvironmentsConfig;
  }
  
  public function getSourceEnvironmentsConfig()
  {
    return $this->sourceEnvironmentsConfig;
  }
  
  public function setSourceProjectId($sourceProjectId)
  {
    $this->sourceProjectId = $sourceProjectId;
  }
  
  public function getSourceProjectId()
  {
    return $this->sourceProjectId;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(GoogleCloudApihubV1PluginInstance::class, 'Google_Service_APIhub_GoogleCloudApihubV1PluginInstance');
