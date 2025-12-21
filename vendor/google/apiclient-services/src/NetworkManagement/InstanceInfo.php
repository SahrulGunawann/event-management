<?php


namespace Google\Service\NetworkManagement;

class InstanceInfo extends \Google\Collection
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_RUNNING = 'RUNNING';
  
  public const STATUS_NOT_RUNNING = 'NOT_RUNNING';
  protected $collection_key = 'networkTags';
  
  public $displayName;
  
  public $externalIp;
  
  public $interface;
  
  public $internalIp;
  
  public $networkTags;
  
  public $networkUri;
  
  public $pscNetworkAttachmentUri;
  
  public $running;
  
  public $serviceAccount;
  
  public $status;
  
  public $uri;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExternalIp($externalIp)
  {
    $this->externalIp = $externalIp;
  }
  
  public function getExternalIp()
  {
    return $this->externalIp;
  }
  
  public function setInterface($interface)
  {
    $this->interface = $interface;
  }
  
  public function getInterface()
  {
    return $this->interface;
  }
  
  public function setInternalIp($internalIp)
  {
    $this->internalIp = $internalIp;
  }
  
  public function getInternalIp()
  {
    return $this->internalIp;
  }
  
  public function setNetworkTags($networkTags)
  {
    $this->networkTags = $networkTags;
  }
  
  public function getNetworkTags()
  {
    return $this->networkTags;
  }
  
  public function setNetworkUri($networkUri)
  {
    $this->networkUri = $networkUri;
  }
  
  public function getNetworkUri()
  {
    return $this->networkUri;
  }
  
  public function setPscNetworkAttachmentUri($pscNetworkAttachmentUri)
  {
    $this->pscNetworkAttachmentUri = $pscNetworkAttachmentUri;
  }
  
  public function getPscNetworkAttachmentUri()
  {
    return $this->pscNetworkAttachmentUri;
  }
  
  public function setRunning($running)
  {
    $this->running = $running;
  }
  
  public function getRunning()
  {
    return $this->running;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(InstanceInfo::class, 'Google_Service_NetworkManagement_InstanceInfo');
