<?php


namespace Google\Service\NetworkSecurity;

class AuthzPolicy extends \Google\Collection
{
  
  public const ACTION_AUTHZ_ACTION_UNSPECIFIED = 'AUTHZ_ACTION_UNSPECIFIED';
  
  public const ACTION_ALLOW = 'ALLOW';
  
  public const ACTION_DENY = 'DENY';
  
  public const ACTION_CUSTOM = 'CUSTOM';
  protected $collection_key = 'httpRules';
  
  public $action;
  
  public $createTime;
  protected $customProviderType = AuthzPolicyCustomProvider::class;
  protected $customProviderDataType = '';
  
  public $description;
  protected $httpRulesType = AuthzPolicyAuthzRule::class;
  protected $httpRulesDataType = 'array';
  
  public $labels;
  
  public $name;
  protected $targetType = AuthzPolicyTarget::class;
  protected $targetDataType = '';
  
  public $updateTime;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomProvider(AuthzPolicyCustomProvider $customProvider)
  {
    $this->customProvider = $customProvider;
  }
  
  public function getCustomProvider()
  {
    return $this->customProvider;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setHttpRules($httpRules)
  {
    $this->httpRules = $httpRules;
  }
  
  public function getHttpRules()
  {
    return $this->httpRules;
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
  
  public function setTarget(AuthzPolicyTarget $target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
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


class_alias(AuthzPolicy::class, 'Google_Service_NetworkSecurity_AuthzPolicy');
