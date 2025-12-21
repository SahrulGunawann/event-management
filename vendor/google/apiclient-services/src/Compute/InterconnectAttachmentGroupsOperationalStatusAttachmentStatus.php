<?php


namespace Google\Service\Compute;

class InterconnectAttachmentGroupsOperationalStatusAttachmentStatus extends \Google\Model
{
  public const IS_ACTIVE_ACTIVE = 'ACTIVE';
  public const IS_ACTIVE_INACTIVE = 'INACTIVE';
  public const IS_ACTIVE_UNSPECIFIED = 'UNSPECIFIED';
  public const STATUS_ATTACHMENT_STATUS_UNKNOWN = 'ATTACHMENT_STATUS_UNKNOWN';
  public const STATUS_CONNECTION_DISABLED = 'CONNECTION_DISABLED';
  public const STATUS_CONNECTION_DOWN = 'CONNECTION_DOWN';
  public const STATUS_CONNECTION_UP = 'CONNECTION_UP';
  public const STATUS_DEFUNCT = 'DEFUNCT';
  public const STATUS_IPSEC_CONFIGURATION_NEEDED_STATUS = 'IPSEC_CONFIGURATION_NEEDED_STATUS';
  public const STATUS_IPSEC_READY_TO_RESUME_FLOW_STATUS = 'IPSEC_READY_TO_RESUME_FLOW_STATUS';
  public const STATUS_IPV4_DOWN_IPV6_UP = 'IPV4_DOWN_IPV6_UP';
  public const STATUS_IPV4_UP_IPV6_DOWN = 'IPV4_UP_IPV6_DOWN';
  public const STATUS_PARTNER_REQUEST_RECEIVED = 'PARTNER_REQUEST_RECEIVED';
  public const STATUS_PENDING_CUSTOMER = 'PENDING_CUSTOMER';
  public const STATUS_PENDING_PARTNER = 'PENDING_PARTNER';
  public const STATUS_PROVISIONED = 'PROVISIONED';
  public const STATUS_ROUTER_CONFIGURATION_BROKEN = 'ROUTER_CONFIGURATION_BROKEN';
  public const STATUS_UNPROVISIONED = 'UNPROVISIONED';
  
  public $adminEnabled;
  
  public $attachment;
  
  public $isActive;
  
  public $status;

  
  public function setAdminEnabled($adminEnabled)
  {
    $this->adminEnabled = $adminEnabled;
  }
  
  public function getAdminEnabled()
  {
    return $this->adminEnabled;
  }
  
  public function setAttachment($attachment)
  {
    $this->attachment = $attachment;
  }
  
  public function getAttachment()
  {
    return $this->attachment;
  }
  
  public function setIsActive($isActive)
  {
    $this->isActive = $isActive;
  }
  
  public function getIsActive()
  {
    return $this->isActive;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(InterconnectAttachmentGroupsOperationalStatusAttachmentStatus::class, 'Google_Service_Compute_InterconnectAttachmentGroupsOperationalStatusAttachmentStatus');
