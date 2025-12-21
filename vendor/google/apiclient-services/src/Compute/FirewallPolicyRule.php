<?php


namespace Google\Service\Compute;

class FirewallPolicyRule extends \Google\Collection
{
  public const DIRECTION_EGRESS = 'EGRESS';
  public const DIRECTION_INGRESS = 'INGRESS';
  protected $collection_key = 'targetServiceAccounts';
  
  public $action;
  
  public $description;
  
  public $direction;
  
  public $disabled;
  
  public $enableLogging;
  
  public $kind;
  protected $matchType = FirewallPolicyRuleMatcher::class;
  protected $matchDataType = '';
  
  public $priority;
  
  public $ruleName;
  
  public $ruleTupleCount;
  
  public $securityProfileGroup;
  
  public $targetResources;
  protected $targetSecureTagsType = FirewallPolicyRuleSecureTag::class;
  protected $targetSecureTagsDataType = 'array';
  
  public $targetServiceAccounts;
  
  public $tlsInspect;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDirection($direction)
  {
    $this->direction = $direction;
  }
  
  public function getDirection()
  {
    return $this->direction;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setEnableLogging($enableLogging)
  {
    $this->enableLogging = $enableLogging;
  }
  
  public function getEnableLogging()
  {
    return $this->enableLogging;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMatch(FirewallPolicyRuleMatcher $match)
  {
    $this->match = $match;
  }
  
  public function getMatch()
  {
    return $this->match;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setRuleName($ruleName)
  {
    $this->ruleName = $ruleName;
  }
  
  public function getRuleName()
  {
    return $this->ruleName;
  }
  
  public function setRuleTupleCount($ruleTupleCount)
  {
    $this->ruleTupleCount = $ruleTupleCount;
  }
  
  public function getRuleTupleCount()
  {
    return $this->ruleTupleCount;
  }
  
  public function setSecurityProfileGroup($securityProfileGroup)
  {
    $this->securityProfileGroup = $securityProfileGroup;
  }
  
  public function getSecurityProfileGroup()
  {
    return $this->securityProfileGroup;
  }
  
  public function setTargetResources($targetResources)
  {
    $this->targetResources = $targetResources;
  }
  
  public function getTargetResources()
  {
    return $this->targetResources;
  }
  
  public function setTargetSecureTags($targetSecureTags)
  {
    $this->targetSecureTags = $targetSecureTags;
  }
  
  public function getTargetSecureTags()
  {
    return $this->targetSecureTags;
  }
  
  public function setTargetServiceAccounts($targetServiceAccounts)
  {
    $this->targetServiceAccounts = $targetServiceAccounts;
  }
  
  public function getTargetServiceAccounts()
  {
    return $this->targetServiceAccounts;
  }
  
  public function setTlsInspect($tlsInspect)
  {
    $this->tlsInspect = $tlsInspect;
  }
  
  public function getTlsInspect()
  {
    return $this->tlsInspect;
  }
}


class_alias(FirewallPolicyRule::class, 'Google_Service_Compute_FirewallPolicyRule');
