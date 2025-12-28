<?php


namespace Google\Service\NetworkSecurity;

class FirewallEndpoint extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_INACTIVE = 'INACTIVE';
  protected $collection_key = 'associations';
  
  public $associatedNetworks;
  protected $associationsType = FirewallEndpointAssociationReference::class;
  protected $associationsDataType = 'array';
  
  public $billingProjectId;
  
  public $createTime;
  
  public $description;
  protected $endpointSettingsType = FirewallEndpointEndpointSettings::class;
  protected $endpointSettingsDataType = '';
  
  public $labels;
  
  public $name;
  
  public $reconciling;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $state;
  
  public $updateTime;

  
  public function setAssociatedNetworks($associatedNetworks)
  {
    $this->associatedNetworks = $associatedNetworks;
  }
  
  public function getAssociatedNetworks()
  {
    return $this->associatedNetworks;
  }
  
  public function setAssociations($associations)
  {
    $this->associations = $associations;
  }
  
  public function getAssociations()
  {
    return $this->associations;
  }
  
  public function setBillingProjectId($billingProjectId)
  {
    $this->billingProjectId = $billingProjectId;
  }
  
  public function getBillingProjectId()
  {
    return $this->billingProjectId;
  }
  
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
  
  public function setEndpointSettings(FirewallEndpointEndpointSettings $endpointSettings)
  {
    $this->endpointSettings = $endpointSettings;
  }
  
  public function getEndpointSettings()
  {
    return $this->endpointSettings;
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
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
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


class_alias(FirewallEndpoint::class, 'Google_Service_NetworkSecurity_FirewallEndpoint');
