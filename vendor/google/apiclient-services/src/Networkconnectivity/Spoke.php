<?php


namespace Google\Service\Networkconnectivity;

class Spoke extends \Google\Collection
{
  
  public const SPOKE_TYPE_SPOKE_TYPE_UNSPECIFIED = 'SPOKE_TYPE_UNSPECIFIED';
  
  public const SPOKE_TYPE_VPN_TUNNEL = 'VPN_TUNNEL';
  
  public const SPOKE_TYPE_INTERCONNECT_ATTACHMENT = 'INTERCONNECT_ATTACHMENT';
  
  public const SPOKE_TYPE_ROUTER_APPLIANCE = 'ROUTER_APPLIANCE';
  
  public const SPOKE_TYPE_VPC_NETWORK = 'VPC_NETWORK';
  
  public const SPOKE_TYPE_PRODUCER_VPC_NETWORK = 'PRODUCER_VPC_NETWORK';
  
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
  protected $collection_key = 'reasons';
  
  public $createTime;
  
  public $description;
  
  public $etag;
  
  public $fieldPathsPendingUpdate;
  
  public $group;
  
  public $hub;
  
  public $labels;
  protected $linkedInterconnectAttachmentsType = LinkedInterconnectAttachments::class;
  protected $linkedInterconnectAttachmentsDataType = '';
  protected $linkedProducerVpcNetworkType = LinkedProducerVpcNetwork::class;
  protected $linkedProducerVpcNetworkDataType = '';
  protected $linkedRouterApplianceInstancesType = LinkedRouterApplianceInstances::class;
  protected $linkedRouterApplianceInstancesDataType = '';
  protected $linkedVpcNetworkType = LinkedVpcNetwork::class;
  protected $linkedVpcNetworkDataType = '';
  protected $linkedVpnTunnelsType = LinkedVpnTunnels::class;
  protected $linkedVpnTunnelsDataType = '';
  
  public $name;
  protected $reasonsType = StateReason::class;
  protected $reasonsDataType = 'array';
  
  public $spokeType;
  
  public $state;
  
  public $uniqueId;
  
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
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setFieldPathsPendingUpdate($fieldPathsPendingUpdate)
  {
    $this->fieldPathsPendingUpdate = $fieldPathsPendingUpdate;
  }
  
  public function getFieldPathsPendingUpdate()
  {
    return $this->fieldPathsPendingUpdate;
  }
  
  public function setGroup($group)
  {
    $this->group = $group;
  }
  
  public function getGroup()
  {
    return $this->group;
  }
  
  public function setHub($hub)
  {
    $this->hub = $hub;
  }
  
  public function getHub()
  {
    return $this->hub;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLinkedInterconnectAttachments(LinkedInterconnectAttachments $linkedInterconnectAttachments)
  {
    $this->linkedInterconnectAttachments = $linkedInterconnectAttachments;
  }
  
  public function getLinkedInterconnectAttachments()
  {
    return $this->linkedInterconnectAttachments;
  }
  
  public function setLinkedProducerVpcNetwork(LinkedProducerVpcNetwork $linkedProducerVpcNetwork)
  {
    $this->linkedProducerVpcNetwork = $linkedProducerVpcNetwork;
  }
  
  public function getLinkedProducerVpcNetwork()
  {
    return $this->linkedProducerVpcNetwork;
  }
  
  public function setLinkedRouterApplianceInstances(LinkedRouterApplianceInstances $linkedRouterApplianceInstances)
  {
    $this->linkedRouterApplianceInstances = $linkedRouterApplianceInstances;
  }
  
  public function getLinkedRouterApplianceInstances()
  {
    return $this->linkedRouterApplianceInstances;
  }
  
  public function setLinkedVpcNetwork(LinkedVpcNetwork $linkedVpcNetwork)
  {
    $this->linkedVpcNetwork = $linkedVpcNetwork;
  }
  
  public function getLinkedVpcNetwork()
  {
    return $this->linkedVpcNetwork;
  }
  
  public function setLinkedVpnTunnels(LinkedVpnTunnels $linkedVpnTunnels)
  {
    $this->linkedVpnTunnels = $linkedVpnTunnels;
  }
  
  public function getLinkedVpnTunnels()
  {
    return $this->linkedVpnTunnels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReasons($reasons)
  {
    $this->reasons = $reasons;
  }
  
  public function getReasons()
  {
    return $this->reasons;
  }
  
  public function setSpokeType($spokeType)
  {
    $this->spokeType = $spokeType;
  }
  
  public function getSpokeType()
  {
    return $this->spokeType;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUniqueId($uniqueId)
  {
    $this->uniqueId = $uniqueId;
  }
  
  public function getUniqueId()
  {
    return $this->uniqueId;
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


class_alias(Spoke::class, 'Google_Service_Networkconnectivity_Spoke');
