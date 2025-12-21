<?php


namespace Google\Service\Compute;

class ServiceAttachment extends \Google\Collection
{
  public const CONNECTION_PREFERENCE_ACCEPT_AUTOMATIC = 'ACCEPT_AUTOMATIC';
  public const CONNECTION_PREFERENCE_ACCEPT_MANUAL = 'ACCEPT_MANUAL';
  public const CONNECTION_PREFERENCE_CONNECTION_PREFERENCE_UNSPECIFIED = 'CONNECTION_PREFERENCE_UNSPECIFIED';
  protected $collection_key = 'natSubnets';
  protected $connectedEndpointsType = ServiceAttachmentConnectedEndpoint::class;
  protected $connectedEndpointsDataType = 'array';
  
  public $connectionPreference;
  protected $consumerAcceptListsType = ServiceAttachmentConsumerProjectLimit::class;
  protected $consumerAcceptListsDataType = 'array';
  
  public $consumerRejectLists;
  
  public $creationTimestamp;
  
  public $description;
  
  public $domainNames;
  
  public $enableProxyProtocol;
  
  public $fingerprint;
  
  public $id;
  
  public $kind;
  
  public $metadata;
  
  public $name;
  
  public $natSubnets;
  
  public $producerForwardingRule;
  
  public $propagatedConnectionLimit;
  protected $pscServiceAttachmentIdType = Uint128::class;
  protected $pscServiceAttachmentIdDataType = '';
  
  public $reconcileConnections;
  
  public $region;
  
  public $selfLink;
  
  public $targetService;

  
  public function setConnectedEndpoints($connectedEndpoints)
  {
    $this->connectedEndpoints = $connectedEndpoints;
  }
  
  public function getConnectedEndpoints()
  {
    return $this->connectedEndpoints;
  }
  
  public function setConnectionPreference($connectionPreference)
  {
    $this->connectionPreference = $connectionPreference;
  }
  
  public function getConnectionPreference()
  {
    return $this->connectionPreference;
  }
  
  public function setConsumerAcceptLists($consumerAcceptLists)
  {
    $this->consumerAcceptLists = $consumerAcceptLists;
  }
  
  public function getConsumerAcceptLists()
  {
    return $this->consumerAcceptLists;
  }
  
  public function setConsumerRejectLists($consumerRejectLists)
  {
    $this->consumerRejectLists = $consumerRejectLists;
  }
  
  public function getConsumerRejectLists()
  {
    return $this->consumerRejectLists;
  }
  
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
  
  public function setDomainNames($domainNames)
  {
    $this->domainNames = $domainNames;
  }
  
  public function getDomainNames()
  {
    return $this->domainNames;
  }
  
  public function setEnableProxyProtocol($enableProxyProtocol)
  {
    $this->enableProxyProtocol = $enableProxyProtocol;
  }
  
  public function getEnableProxyProtocol()
  {
    return $this->enableProxyProtocol;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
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
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNatSubnets($natSubnets)
  {
    $this->natSubnets = $natSubnets;
  }
  
  public function getNatSubnets()
  {
    return $this->natSubnets;
  }
  
  public function setProducerForwardingRule($producerForwardingRule)
  {
    $this->producerForwardingRule = $producerForwardingRule;
  }
  
  public function getProducerForwardingRule()
  {
    return $this->producerForwardingRule;
  }
  
  public function setPropagatedConnectionLimit($propagatedConnectionLimit)
  {
    $this->propagatedConnectionLimit = $propagatedConnectionLimit;
  }
  
  public function getPropagatedConnectionLimit()
  {
    return $this->propagatedConnectionLimit;
  }
  
  public function setPscServiceAttachmentId(Uint128 $pscServiceAttachmentId)
  {
    $this->pscServiceAttachmentId = $pscServiceAttachmentId;
  }
  
  public function getPscServiceAttachmentId()
  {
    return $this->pscServiceAttachmentId;
  }
  
  public function setReconcileConnections($reconcileConnections)
  {
    $this->reconcileConnections = $reconcileConnections;
  }
  
  public function getReconcileConnections()
  {
    return $this->reconcileConnections;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setTargetService($targetService)
  {
    $this->targetService = $targetService;
  }
  
  public function getTargetService()
  {
    return $this->targetService;
  }
}


class_alias(ServiceAttachment::class, 'Google_Service_Compute_ServiceAttachment');
