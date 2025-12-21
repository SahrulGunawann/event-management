<?php


namespace Google\Service\Baremetalsolution;

class ProvisioningConfig extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_DRAFT = 'DRAFT';
  
  public const STATE_SUBMITTED = 'SUBMITTED';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_PROVISIONED = 'PROVISIONED';
  
  public const STATE_VALIDATED = 'VALIDATED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_FAILED = 'FAILED';
  protected $collection_key = 'volumes';
  
  public $cloudConsoleUri;
  
  public $customId;
  
  public $email;
  
  public $handoverServiceAccount;
  protected $instancesType = InstanceConfig::class;
  protected $instancesDataType = 'array';
  
  public $location;
  
  public $name;
  protected $networksType = NetworkConfig::class;
  protected $networksDataType = 'array';
  
  public $pod;
  
  public $state;
  
  public $statusMessage;
  
  public $ticketId;
  
  public $updateTime;
  protected $volumesType = VolumeConfig::class;
  protected $volumesDataType = 'array';
  
  public $vpcScEnabled;

  
  public function setCloudConsoleUri($cloudConsoleUri)
  {
    $this->cloudConsoleUri = $cloudConsoleUri;
  }
  
  public function getCloudConsoleUri()
  {
    return $this->cloudConsoleUri;
  }
  
  public function setCustomId($customId)
  {
    $this->customId = $customId;
  }
  
  public function getCustomId()
  {
    return $this->customId;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setHandoverServiceAccount($handoverServiceAccount)
  {
    $this->handoverServiceAccount = $handoverServiceAccount;
  }
  
  public function getHandoverServiceAccount()
  {
    return $this->handoverServiceAccount;
  }
  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworks($networks)
  {
    $this->networks = $networks;
  }
  
  public function getNetworks()
  {
    return $this->networks;
  }
  
  public function setPod($pod)
  {
    $this->pod = $pod;
  }
  
  public function getPod()
  {
    return $this->pod;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStatusMessage($statusMessage)
  {
    $this->statusMessage = $statusMessage;
  }
  
  public function getStatusMessage()
  {
    return $this->statusMessage;
  }
  
  public function setTicketId($ticketId)
  {
    $this->ticketId = $ticketId;
  }
  
  public function getTicketId()
  {
    return $this->ticketId;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVolumes($volumes)
  {
    $this->volumes = $volumes;
  }
  
  public function getVolumes()
  {
    return $this->volumes;
  }
  
  public function setVpcScEnabled($vpcScEnabled)
  {
    $this->vpcScEnabled = $vpcScEnabled;
  }
  
  public function getVpcScEnabled()
  {
    return $this->vpcScEnabled;
  }
}


class_alias(ProvisioningConfig::class, 'Google_Service_Baremetalsolution_ProvisioningConfig');
