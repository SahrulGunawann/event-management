<?php


namespace Google\Service\Compute;

class ExternalVpnGateway extends \Google\Collection
{
  
  public const REDUNDANCY_TYPE_FOUR_IPS_REDUNDANCY = 'FOUR_IPS_REDUNDANCY';
  
  public const REDUNDANCY_TYPE_SINGLE_IP_INTERNALLY_REDUNDANT = 'SINGLE_IP_INTERNALLY_REDUNDANT';
  
  public const REDUNDANCY_TYPE_TWO_IPS_REDUNDANCY = 'TWO_IPS_REDUNDANCY';
  protected $collection_key = 'interfaces';
  
  public $creationTimestamp;
  
  public $description;
  
  public $id;
  protected $interfacesType = ExternalVpnGatewayInterface::class;
  protected $interfacesDataType = 'array';
  
  public $kind;
  
  public $labelFingerprint;
  
  public $labels;
  
  public $name;
  
  public $redundancyType;
  
  public $selfLink;

  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInterfaces($interfaces)
  {
    $this->interfaces = $interfaces;
  }
  
  public function getInterfaces()
  {
    return $this->interfaces;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabelFingerprint($labelFingerprint)
  {
    $this->labelFingerprint = $labelFingerprint;
  }
  
  public function getLabelFingerprint()
  {
    return $this->labelFingerprint;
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
  
  public function setRedundancyType($redundancyType)
  {
    $this->redundancyType = $redundancyType;
  }
  
  public function getRedundancyType()
  {
    return $this->redundancyType;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
}


class_alias(ExternalVpnGateway::class, 'Google_Service_Compute_ExternalVpnGateway');
