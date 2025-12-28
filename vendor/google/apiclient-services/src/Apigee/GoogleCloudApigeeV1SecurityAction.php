<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityAction extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ENABLED = 'ENABLED';
  
  public const STATE_DISABLED = 'DISABLED';
  protected $collection_key = 'apiProxies';
  protected $allowType = GoogleCloudApigeeV1SecurityActionAllow::class;
  protected $allowDataType = '';
  
  public $apiProxies;
  protected $conditionConfigType = GoogleCloudApigeeV1SecurityActionConditionConfig::class;
  protected $conditionConfigDataType = '';
  
  public $createTime;
  protected $denyType = GoogleCloudApigeeV1SecurityActionDeny::class;
  protected $denyDataType = '';
  
  public $description;
  
  public $expireTime;
  protected $flagType = GoogleCloudApigeeV1SecurityActionFlag::class;
  protected $flagDataType = '';
  
  public $name;
  
  public $state;
  
  public $ttl;
  
  public $updateTime;

  
  public function setAllow(GoogleCloudApigeeV1SecurityActionAllow $allow)
  {
    $this->allow = $allow;
  }
  
  public function getAllow()
  {
    return $this->allow;
  }
  
  public function setApiProxies($apiProxies)
  {
    $this->apiProxies = $apiProxies;
  }
  
  public function getApiProxies()
  {
    return $this->apiProxies;
  }
  
  public function setConditionConfig(GoogleCloudApigeeV1SecurityActionConditionConfig $conditionConfig)
  {
    $this->conditionConfig = $conditionConfig;
  }
  
  public function getConditionConfig()
  {
    return $this->conditionConfig;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeny(GoogleCloudApigeeV1SecurityActionDeny $deny)
  {
    $this->deny = $deny;
  }
  
  public function getDeny()
  {
    return $this->deny;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setFlag(GoogleCloudApigeeV1SecurityActionFlag $flag)
  {
    $this->flag = $flag;
  }
  
  public function getFlag()
  {
    return $this->flag;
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
  
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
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


class_alias(GoogleCloudApigeeV1SecurityAction::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityAction');
