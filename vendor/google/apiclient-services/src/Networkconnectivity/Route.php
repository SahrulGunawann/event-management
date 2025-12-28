<?php


namespace Google\Service\Networkconnectivity;

class Route extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ACCEPTING = 'ACCEPTING';
  
  public const STATE_REJECTING = 'REJECTING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_INACTIVE = 'INACTIVE';
  
  public const STATE_OBSOLETE = 'OBSOLETE';
  
  public const STATE_FAILED = 'FAILED';
  
  public const TYPE_ROUTE_TYPE_UNSPECIFIED = 'ROUTE_TYPE_UNSPECIFIED';
  
  public const TYPE_VPC_PRIMARY_SUBNET = 'VPC_PRIMARY_SUBNET';
  
  public const TYPE_VPC_SECONDARY_SUBNET = 'VPC_SECONDARY_SUBNET';
  
  public const TYPE_DYNAMIC_ROUTE = 'DYNAMIC_ROUTE';
  
  public $createTime;
  
  public $description;
  
  public $ipCidrRange;
  
  public $labels;
  
  public $location;
  
  public $name;
  protected $nextHopInterconnectAttachmentType = NextHopInterconnectAttachment::class;
  protected $nextHopInterconnectAttachmentDataType = '';
  protected $nextHopRouterApplianceInstanceType = NextHopRouterApplianceInstance::class;
  protected $nextHopRouterApplianceInstanceDataType = '';
  protected $nextHopSpokeType = NextHopSpoke::class;
  protected $nextHopSpokeDataType = '';
  protected $nextHopVpcNetworkType = NextHopVpcNetwork::class;
  protected $nextHopVpcNetworkDataType = '';
  protected $nextHopVpnTunnelType = NextHopVPNTunnel::class;
  protected $nextHopVpnTunnelDataType = '';
  
  public $priority;
  
  public $spoke;
  
  public $state;
  
  public $type;
  
  public $uid;
  
  public $updateTime;

  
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
  
  public function setIpCidrRange($ipCidrRange)
  {
    $this->ipCidrRange = $ipCidrRange;
  }
  
  public function getIpCidrRange()
  {
    return $this->ipCidrRange;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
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
  
  public function setNextHopInterconnectAttachment(NextHopInterconnectAttachment $nextHopInterconnectAttachment)
  {
    $this->nextHopInterconnectAttachment = $nextHopInterconnectAttachment;
  }
  
  public function getNextHopInterconnectAttachment()
  {
    return $this->nextHopInterconnectAttachment;
  }
  
  public function setNextHopRouterApplianceInstance(NextHopRouterApplianceInstance $nextHopRouterApplianceInstance)
  {
    $this->nextHopRouterApplianceInstance = $nextHopRouterApplianceInstance;
  }
  
  public function getNextHopRouterApplianceInstance()
  {
    return $this->nextHopRouterApplianceInstance;
  }
  
  public function setNextHopSpoke(NextHopSpoke $nextHopSpoke)
  {
    $this->nextHopSpoke = $nextHopSpoke;
  }
  
  public function getNextHopSpoke()
  {
    return $this->nextHopSpoke;
  }
  
  public function setNextHopVpcNetwork(NextHopVpcNetwork $nextHopVpcNetwork)
  {
    $this->nextHopVpcNetwork = $nextHopVpcNetwork;
  }
  
  public function getNextHopVpcNetwork()
  {
    return $this->nextHopVpcNetwork;
  }
  
  public function setNextHopVpnTunnel(NextHopVPNTunnel $nextHopVpnTunnel)
  {
    $this->nextHopVpnTunnel = $nextHopVpnTunnel;
  }
  
  public function getNextHopVpnTunnel()
  {
    return $this->nextHopVpnTunnel;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setSpoke($spoke)
  {
    $this->spoke = $spoke;
  }
  
  public function getSpoke()
  {
    return $this->spoke;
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
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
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


class_alias(Route::class, 'Google_Service_Networkconnectivity_Route');
