<?php


namespace Google\Service\NetworkManagement;

class FirewallInfo extends \Google\Collection
{
  
  public const FIREWALL_RULE_TYPE_FIREWALL_RULE_TYPE_UNSPECIFIED = 'FIREWALL_RULE_TYPE_UNSPECIFIED';
  
  public const FIREWALL_RULE_TYPE_HIERARCHICAL_FIREWALL_POLICY_RULE = 'HIERARCHICAL_FIREWALL_POLICY_RULE';
  
  public const FIREWALL_RULE_TYPE_VPC_FIREWALL_RULE = 'VPC_FIREWALL_RULE';
  
  public const FIREWALL_RULE_TYPE_IMPLIED_VPC_FIREWALL_RULE = 'IMPLIED_VPC_FIREWALL_RULE';
  
  public const FIREWALL_RULE_TYPE_SERVERLESS_VPC_ACCESS_MANAGED_FIREWALL_RULE = 'SERVERLESS_VPC_ACCESS_MANAGED_FIREWALL_RULE';
  
  public const FIREWALL_RULE_TYPE_NETWORK_FIREWALL_POLICY_RULE = 'NETWORK_FIREWALL_POLICY_RULE';
  
  public const FIREWALL_RULE_TYPE_NETWORK_REGIONAL_FIREWALL_POLICY_RULE = 'NETWORK_REGIONAL_FIREWALL_POLICY_RULE';
  
  public const FIREWALL_RULE_TYPE_SYSTEM_NETWORK_FIREWALL_POLICY_RULE = 'SYSTEM_NETWORK_FIREWALL_POLICY_RULE';
  
  public const FIREWALL_RULE_TYPE_SYSTEM_REGIONAL_NETWORK_FIREWALL_POLICY_RULE = 'SYSTEM_REGIONAL_NETWORK_FIREWALL_POLICY_RULE';
  
  public const FIREWALL_RULE_TYPE_UNSUPPORTED_FIREWALL_POLICY_RULE = 'UNSUPPORTED_FIREWALL_POLICY_RULE';
  
  public const FIREWALL_RULE_TYPE_TRACKING_STATE = 'TRACKING_STATE';
  
  public const FIREWALL_RULE_TYPE_ANALYSIS_SKIPPED = 'ANALYSIS_SKIPPED';
  
  public const TARGET_TYPE_TARGET_TYPE_UNSPECIFIED = 'TARGET_TYPE_UNSPECIFIED';
  
  public const TARGET_TYPE_INSTANCES = 'INSTANCES';
  
  public const TARGET_TYPE_INTERNAL_MANAGED_LB = 'INTERNAL_MANAGED_LB';
  protected $collection_key = 'targetTags';
  
  public $action;
  
  public $direction;
  
  public $displayName;
  
  public $firewallRuleType;
  
  public $networkUri;
  
  public $policy;
  
  public $policyPriority;
  
  public $policyUri;
  
  public $priority;
  
  public $targetServiceAccounts;
  
  public $targetTags;
  
  public $targetType;
  
  public $uri;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setDirection($direction)
  {
    $this->direction = $direction;
  }
  
  public function getDirection()
  {
    return $this->direction;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFirewallRuleType($firewallRuleType)
  {
    $this->firewallRuleType = $firewallRuleType;
  }
  
  public function getFirewallRuleType()
  {
    return $this->firewallRuleType;
  }
  
  public function setNetworkUri($networkUri)
  {
    $this->networkUri = $networkUri;
  }
  
  public function getNetworkUri()
  {
    return $this->networkUri;
  }
  
  public function setPolicy($policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
  
  public function setPolicyPriority($policyPriority)
  {
    $this->policyPriority = $policyPriority;
  }
  
  public function getPolicyPriority()
  {
    return $this->policyPriority;
  }
  
  public function setPolicyUri($policyUri)
  {
    $this->policyUri = $policyUri;
  }
  
  public function getPolicyUri()
  {
    return $this->policyUri;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setTargetServiceAccounts($targetServiceAccounts)
  {
    $this->targetServiceAccounts = $targetServiceAccounts;
  }
  
  public function getTargetServiceAccounts()
  {
    return $this->targetServiceAccounts;
  }
  
  public function setTargetTags($targetTags)
  {
    $this->targetTags = $targetTags;
  }
  
  public function getTargetTags()
  {
    return $this->targetTags;
  }
  
  public function setTargetType($targetType)
  {
    $this->targetType = $targetType;
  }
  
  public function getTargetType()
  {
    return $this->targetType;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(FirewallInfo::class, 'Google_Service_NetworkManagement_FirewallInfo');
