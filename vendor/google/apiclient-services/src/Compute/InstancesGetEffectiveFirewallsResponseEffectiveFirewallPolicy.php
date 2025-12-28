<?php


namespace Google\Service\Compute;

class InstancesGetEffectiveFirewallsResponseEffectiveFirewallPolicy extends \Google\Collection
{
  public const TYPE_HIERARCHY = 'HIERARCHY';
  public const TYPE_NETWORK = 'NETWORK';
  public const TYPE_NETWORK_REGIONAL = 'NETWORK_REGIONAL';
  public const TYPE_SYSTEM_GLOBAL = 'SYSTEM_GLOBAL';
  public const TYPE_SYSTEM_REGIONAL = 'SYSTEM_REGIONAL';
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  protected $collection_key = 'rules';
  
  public $displayName;
  
  public $name;
  protected $packetMirroringRulesType = FirewallPolicyRule::class;
  protected $packetMirroringRulesDataType = 'array';
  
  public $priority;
  protected $rulesType = FirewallPolicyRule::class;
  protected $rulesDataType = 'array';
  
  public $shortName;
  
  public $type;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPacketMirroringRules($packetMirroringRules)
  {
    $this->packetMirroringRules = $packetMirroringRules;
  }
  
  public function getPacketMirroringRules()
  {
    return $this->packetMirroringRules;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setRules($rules)
  {
    $this->rules = $rules;
  }
  
  public function getRules()
  {
    return $this->rules;
  }
  
  public function setShortName($shortName)
  {
    $this->shortName = $shortName;
  }
  
  public function getShortName()
  {
    return $this->shortName;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(InstancesGetEffectiveFirewallsResponseEffectiveFirewallPolicy::class, 'Google_Service_Compute_InstancesGetEffectiveFirewallsResponseEffectiveFirewallPolicy');
