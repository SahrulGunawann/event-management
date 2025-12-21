<?php


namespace Google\Service\Compute;

class InterconnectAttachmentGroupsOperationalStatus extends \Google\Collection
{
  public const GROUP_STATUS_DEGRADED = 'DEGRADED';
  public const GROUP_STATUS_FULLY_DOWN = 'FULLY_DOWN';
  public const GROUP_STATUS_FULLY_UP = 'FULLY_UP';
  public const GROUP_STATUS_UNSPECIFIED = 'UNSPECIFIED';
  protected $collection_key = 'attachmentStatuses';
  protected $attachmentStatusesType = InterconnectAttachmentGroupsOperationalStatusAttachmentStatus::class;
  protected $attachmentStatusesDataType = 'array';
  protected $configuredType = InterconnectAttachmentGroupConfigured::class;
  protected $configuredDataType = '';
  
  public $groupStatus;
  protected $intentType = InterconnectAttachmentGroupIntent::class;
  protected $intentDataType = '';
  protected $operationalType = InterconnectAttachmentGroupConfigured::class;
  protected $operationalDataType = '';

  
  public function setAttachmentStatuses($attachmentStatuses)
  {
    $this->attachmentStatuses = $attachmentStatuses;
  }
  
  public function getAttachmentStatuses()
  {
    return $this->attachmentStatuses;
  }
  
  public function setConfigured(InterconnectAttachmentGroupConfigured $configured)
  {
    $this->configured = $configured;
  }
  
  public function getConfigured()
  {
    return $this->configured;
  }
  
  public function setGroupStatus($groupStatus)
  {
    $this->groupStatus = $groupStatus;
  }
  
  public function getGroupStatus()
  {
    return $this->groupStatus;
  }
  
  public function setIntent(InterconnectAttachmentGroupIntent $intent)
  {
    $this->intent = $intent;
  }
  
  public function getIntent()
  {
    return $this->intent;
  }
  
  public function setOperational(InterconnectAttachmentGroupConfigured $operational)
  {
    $this->operational = $operational;
  }
  
  public function getOperational()
  {
    return $this->operational;
  }
}


class_alias(InterconnectAttachmentGroupsOperationalStatus::class, 'Google_Service_Compute_InterconnectAttachmentGroupsOperationalStatus');
