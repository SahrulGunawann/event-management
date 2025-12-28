<?php


namespace Google\Service\Compute;

class Firewall extends \Google\Collection
{
  
  public const DIRECTION_EGRESS = 'EGRESS';
  
  public const DIRECTION_INGRESS = 'INGRESS';
  protected $collection_key = 'targetTags';
  protected $allowedType = FirewallAllowed::class;
  protected $allowedDataType = 'array';
  
  public $creationTimestamp;
  protected $deniedType = FirewallDenied::class;
  protected $deniedDataType = 'array';
  
  public $description;
  
  public $destinationRanges;
  
  public $direction;
  
  public $disabled;
  
  public $id;
  
  public $kind;
  protected $logConfigType = FirewallLogConfig::class;
  protected $logConfigDataType = '';
  
  public $name;
  
  public $network;
  protected $paramsType = FirewallParams::class;
  protected $paramsDataType = '';
  
  public $priority;
  
  public $selfLink;
  
  public $sourceRanges;
  
  public $sourceServiceAccounts;
  
  public $sourceTags;
  
  public $targetServiceAccounts;
  
  public $targetTags;

  
  public function setAllowed($allowed)
  {
    $this->allowed = $allowed;
  }
  
  public function getAllowed()
  {
    return $this->allowed;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDenied($denied)
  {
    $this->denied = $denied;
  }
  
  public function getDenied()
  {
    return $this->denied;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDestinationRanges($destinationRanges)
  {
    $this->destinationRanges = $destinationRanges;
  }
  
  public function getDestinationRanges()
  {
    return $this->destinationRanges;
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
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLogConfig(FirewallLogConfig $logConfig)
  {
    $this->logConfig = $logConfig;
  }
  
  public function getLogConfig()
  {
    return $this->logConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setParams(FirewallParams $params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setSourceRanges($sourceRanges)
  {
    $this->sourceRanges = $sourceRanges;
  }
  
  public function getSourceRanges()
  {
    return $this->sourceRanges;
  }
  
  public function setSourceServiceAccounts($sourceServiceAccounts)
  {
    $this->sourceServiceAccounts = $sourceServiceAccounts;
  }
  
  public function getSourceServiceAccounts()
  {
    return $this->sourceServiceAccounts;
  }
  
  public function setSourceTags($sourceTags)
  {
    $this->sourceTags = $sourceTags;
  }
  
  public function getSourceTags()
  {
    return $this->sourceTags;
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
}


class_alias(Firewall::class, 'Google_Service_Compute_Firewall');
