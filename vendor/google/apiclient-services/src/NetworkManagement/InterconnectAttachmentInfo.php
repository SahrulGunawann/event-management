<?php


namespace Google\Service\NetworkManagement;

class InterconnectAttachmentInfo extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_DEDICATED = 'DEDICATED';
  
  public const TYPE_PARTNER = 'PARTNER';
  
  public const TYPE_PARTNER_PROVIDER = 'PARTNER_PROVIDER';
  
  public const TYPE_L2_DEDICATED = 'L2_DEDICATED';
  
  public $cloudRouterUri;
  
  public $displayName;
  
  public $interconnectUri;
  
  public $l2AttachmentMatchedIpAddress;
  
  public $region;
  
  public $type;
  
  public $uri;

  
  public function setCloudRouterUri($cloudRouterUri)
  {
    $this->cloudRouterUri = $cloudRouterUri;
  }
  
  public function getCloudRouterUri()
  {
    return $this->cloudRouterUri;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setInterconnectUri($interconnectUri)
  {
    $this->interconnectUri = $interconnectUri;
  }
  
  public function getInterconnectUri()
  {
    return $this->interconnectUri;
  }
  
  public function setL2AttachmentMatchedIpAddress($l2AttachmentMatchedIpAddress)
  {
    $this->l2AttachmentMatchedIpAddress = $l2AttachmentMatchedIpAddress;
  }
  
  public function getL2AttachmentMatchedIpAddress()
  {
    return $this->l2AttachmentMatchedIpAddress;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(InterconnectAttachmentInfo::class, 'Google_Service_NetworkManagement_InterconnectAttachmentInfo');
