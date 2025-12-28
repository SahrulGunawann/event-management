<?php


namespace Google\Service\Compute;

class InterconnectGroupsOperationalStatus extends \Google\Collection
{
  public const GROUP_STATUS_DEGRADED = 'DEGRADED';
  public const GROUP_STATUS_FULLY_DOWN = 'FULLY_DOWN';
  public const GROUP_STATUS_FULLY_UP = 'FULLY_UP';
  public const GROUP_STATUS_GROUPS_STATUS_UNSPECIFIED = 'GROUPS_STATUS_UNSPECIFIED';
  protected $collection_key = 'interconnectStatuses';
  protected $configuredType = InterconnectGroupConfigured::class;
  protected $configuredDataType = '';
  
  public $groupStatus;
  protected $intentType = InterconnectGroupIntent::class;
  protected $intentDataType = '';
  protected $interconnectStatusesType = InterconnectGroupsOperationalStatusInterconnectStatus::class;
  protected $interconnectStatusesDataType = 'array';
  protected $operationalType = InterconnectGroupConfigured::class;
  protected $operationalDataType = '';

  
  public function setConfigured(InterconnectGroupConfigured $configured)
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
  
  public function setIntent(InterconnectGroupIntent $intent)
  {
    $this->intent = $intent;
  }
  
  public function getIntent()
  {
    return $this->intent;
  }
  
  public function setInterconnectStatuses($interconnectStatuses)
  {
    $this->interconnectStatuses = $interconnectStatuses;
  }
  
  public function getInterconnectStatuses()
  {
    return $this->interconnectStatuses;
  }
  
  public function setOperational(InterconnectGroupConfigured $operational)
  {
    $this->operational = $operational;
  }
  
  public function getOperational()
  {
    return $this->operational;
  }
}


class_alias(InterconnectGroupsOperationalStatus::class, 'Google_Service_Compute_InterconnectGroupsOperationalStatus');
