<?php


namespace Google\Service\Baremetalsolution;

class Network extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_PROVISIONED = 'PROVISIONED';
  
  public const STATE_DEPROVISIONING = 'DEPROVISIONING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_CLIENT = 'CLIENT';
  
  public const TYPE_PRIVATE = 'PRIVATE';
  protected $collection_key = 'reservations';
  
  public $cidr;
  
  public $gatewayIp;
  
  public $id;
  
  public $ipAddress;
  
  public $jumboFramesEnabled;
  
  public $labels;
  
  public $macAddress;
  protected $mountPointsType = NetworkMountPoint::class;
  protected $mountPointsDataType = 'array';
  
  public $name;
  
  public $pod;
  protected $reservationsType = NetworkAddressReservation::class;
  protected $reservationsDataType = 'array';
  
  public $servicesCidr;
  
  public $state;
  
  public $type;
  
  public $vlanId;
  protected $vrfType = VRF::class;
  protected $vrfDataType = '';
  
  public $vrfAttachment;

  
  public function setCidr($cidr)
  {
    $this->cidr = $cidr;
  }
  
  public function getCidr()
  {
    return $this->cidr;
  }
  
  public function setGatewayIp($gatewayIp)
  {
    $this->gatewayIp = $gatewayIp;
  }
  
  public function getGatewayIp()
  {
    return $this->gatewayIp;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setJumboFramesEnabled($jumboFramesEnabled)
  {
    $this->jumboFramesEnabled = $jumboFramesEnabled;
  }
  
  public function getJumboFramesEnabled()
  {
    return $this->jumboFramesEnabled;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMacAddress($macAddress)
  {
    $this->macAddress = $macAddress;
  }
  
  public function getMacAddress()
  {
    return $this->macAddress;
  }
  
  public function setMountPoints($mountPoints)
  {
    $this->mountPoints = $mountPoints;
  }
  
  public function getMountPoints()
  {
    return $this->mountPoints;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPod($pod)
  {
    $this->pod = $pod;
  }
  
  public function getPod()
  {
    return $this->pod;
  }
  
  public function setReservations($reservations)
  {
    $this->reservations = $reservations;
  }
  
  public function getReservations()
  {
    return $this->reservations;
  }
  
  public function setServicesCidr($servicesCidr)
  {
    $this->servicesCidr = $servicesCidr;
  }
  
  public function getServicesCidr()
  {
    return $this->servicesCidr;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setVlanId($vlanId)
  {
    $this->vlanId = $vlanId;
  }
  
  public function getVlanId()
  {
    return $this->vlanId;
  }
  
  public function setVrf(VRF $vrf)
  {
    $this->vrf = $vrf;
  }
  
  public function getVrf()
  {
    return $this->vrf;
  }
  
  public function setVrfAttachment($vrfAttachment)
  {
    $this->vrfAttachment = $vrfAttachment;
  }
  
  public function getVrfAttachment()
  {
    return $this->vrfAttachment;
  }
}


class_alias(Network::class, 'Google_Service_Baremetalsolution_Network');
