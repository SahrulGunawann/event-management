<?php


namespace Google\Service\Compute;

class VpnTunnel extends \Google\Collection
{
  
  public const STATUS_ALLOCATING_RESOURCES = 'ALLOCATING_RESOURCES';
  
  public const STATUS_AUTHORIZATION_ERROR = 'AUTHORIZATION_ERROR';
  
  public const STATUS_DEPROVISIONING = 'DEPROVISIONING';
  
  public const STATUS_ESTABLISHED = 'ESTABLISHED';
  
  public const STATUS_FAILED = 'FAILED';
  
  public const STATUS_FIRST_HANDSHAKE = 'FIRST_HANDSHAKE';
  
  public const STATUS_NEGOTIATION_FAILURE = 'NEGOTIATION_FAILURE';
  
  public const STATUS_NETWORK_ERROR = 'NETWORK_ERROR';
  
  public const STATUS_NO_INCOMING_PACKETS = 'NO_INCOMING_PACKETS';
  
  public const STATUS_PROVISIONING = 'PROVISIONING';
  
  public const STATUS_REJECTED = 'REJECTED';
  
  public const STATUS_STOPPED = 'STOPPED';
  
  public const STATUS_WAITING_FOR_FULL_CONFIG = 'WAITING_FOR_FULL_CONFIG';
  protected $collection_key = 'remoteTrafficSelector';
  protected $cipherSuiteType = VpnTunnelCipherSuite::class;
  protected $cipherSuiteDataType = '';
  
  public $creationTimestamp;
  
  public $description;
  
  public $detailedStatus;
  
  public $id;
  
  public $ikeVersion;
  
  public $kind;
  
  public $labelFingerprint;
  
  public $labels;
  
  public $localTrafficSelector;
  
  public $name;
  
  public $peerExternalGateway;
  
  public $peerExternalGatewayInterface;
  
  public $peerGcpGateway;
  
  public $peerIp;
  
  public $region;
  
  public $remoteTrafficSelector;
  
  public $router;
  
  public $selfLink;
  
  public $sharedSecret;
  
  public $sharedSecretHash;
  
  public $status;
  
  public $targetVpnGateway;
  
  public $vpnGateway;
  
  public $vpnGatewayInterface;

  
  public function setCipherSuite(VpnTunnelCipherSuite $cipherSuite)
  {
    $this->cipherSuite = $cipherSuite;
  }
  
  public function getCipherSuite()
  {
    return $this->cipherSuite;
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
  
  public function setDetailedStatus($detailedStatus)
  {
    $this->detailedStatus = $detailedStatus;
  }
  
  public function getDetailedStatus()
  {
    return $this->detailedStatus;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIkeVersion($ikeVersion)
  {
    $this->ikeVersion = $ikeVersion;
  }
  
  public function getIkeVersion()
  {
    return $this->ikeVersion;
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
  
  public function setLocalTrafficSelector($localTrafficSelector)
  {
    $this->localTrafficSelector = $localTrafficSelector;
  }
  
  public function getLocalTrafficSelector()
  {
    return $this->localTrafficSelector;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPeerExternalGateway($peerExternalGateway)
  {
    $this->peerExternalGateway = $peerExternalGateway;
  }
  
  public function getPeerExternalGateway()
  {
    return $this->peerExternalGateway;
  }
  
  public function setPeerExternalGatewayInterface($peerExternalGatewayInterface)
  {
    $this->peerExternalGatewayInterface = $peerExternalGatewayInterface;
  }
  
  public function getPeerExternalGatewayInterface()
  {
    return $this->peerExternalGatewayInterface;
  }
  
  public function setPeerGcpGateway($peerGcpGateway)
  {
    $this->peerGcpGateway = $peerGcpGateway;
  }
  
  public function getPeerGcpGateway()
  {
    return $this->peerGcpGateway;
  }
  
  public function setPeerIp($peerIp)
  {
    $this->peerIp = $peerIp;
  }
  
  public function getPeerIp()
  {
    return $this->peerIp;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setRemoteTrafficSelector($remoteTrafficSelector)
  {
    $this->remoteTrafficSelector = $remoteTrafficSelector;
  }
  
  public function getRemoteTrafficSelector()
  {
    return $this->remoteTrafficSelector;
  }
  
  public function setRouter($router)
  {
    $this->router = $router;
  }
  
  public function getRouter()
  {
    return $this->router;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setSharedSecret($sharedSecret)
  {
    $this->sharedSecret = $sharedSecret;
  }
  
  public function getSharedSecret()
  {
    return $this->sharedSecret;
  }
  
  public function setSharedSecretHash($sharedSecretHash)
  {
    $this->sharedSecretHash = $sharedSecretHash;
  }
  
  public function getSharedSecretHash()
  {
    return $this->sharedSecretHash;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTargetVpnGateway($targetVpnGateway)
  {
    $this->targetVpnGateway = $targetVpnGateway;
  }
  
  public function getTargetVpnGateway()
  {
    return $this->targetVpnGateway;
  }
  
  public function setVpnGateway($vpnGateway)
  {
    $this->vpnGateway = $vpnGateway;
  }
  
  public function getVpnGateway()
  {
    return $this->vpnGateway;
  }
  
  public function setVpnGatewayInterface($vpnGatewayInterface)
  {
    $this->vpnGatewayInterface = $vpnGatewayInterface;
  }
  
  public function getVpnGatewayInterface()
  {
    return $this->vpnGatewayInterface;
  }
}


class_alias(VpnTunnel::class, 'Google_Service_Compute_VpnTunnel');
