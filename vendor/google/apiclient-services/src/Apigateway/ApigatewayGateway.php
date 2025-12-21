<?php


namespace Google\Service\Apigateway;

class ApigatewayGateway extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public $apiConfig;
  
  public $createTime;
  
  public $defaultHostname;
  
  public $displayName;
  
  public $labels;
  
  public $name;
  
  public $state;
  
  public $updateTime;

  
  public function setApiConfig($apiConfig)
  {
    $this->apiConfig = $apiConfig;
  }
  
  public function getApiConfig()
  {
    return $this->apiConfig;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDefaultHostname($defaultHostname)
  {
    $this->defaultHostname = $defaultHostname;
  }
  
  public function getDefaultHostname()
  {
    return $this->defaultHostname;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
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
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(ApigatewayGateway::class, 'Google_Service_Apigateway_ApigatewayGateway');
