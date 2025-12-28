<?php


namespace Google\Service\DisplayVideo;

class GuaranteedOrderStatus extends \Google\Model
{
  
  public const CONFIG_STATUS_GUARANTEED_ORDER_CONFIG_STATUS_UNSPECIFIED = 'GUARANTEED_ORDER_CONFIG_STATUS_UNSPECIFIED';
  
  public const CONFIG_STATUS_PENDING = 'PENDING';
  
  public const CONFIG_STATUS_COMPLETED = 'COMPLETED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_UNSPECIFIED = 'ENTITY_STATUS_UNSPECIFIED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_ACTIVE = 'ENTITY_STATUS_ACTIVE';
  
  public const ENTITY_STATUS_ENTITY_STATUS_ARCHIVED = 'ENTITY_STATUS_ARCHIVED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_DRAFT = 'ENTITY_STATUS_DRAFT';
  
  public const ENTITY_STATUS_ENTITY_STATUS_PAUSED = 'ENTITY_STATUS_PAUSED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_SCHEDULED_FOR_DELETION = 'ENTITY_STATUS_SCHEDULED_FOR_DELETION';
  
  public $configStatus;
  
  public $entityPauseReason;
  
  public $entityStatus;

  
  public function setConfigStatus($configStatus)
  {
    $this->configStatus = $configStatus;
  }
  
  public function getConfigStatus()
  {
    return $this->configStatus;
  }
  
  public function setEntityPauseReason($entityPauseReason)
  {
    $this->entityPauseReason = $entityPauseReason;
  }
  
  public function getEntityPauseReason()
  {
    return $this->entityPauseReason;
  }
  
  public function setEntityStatus($entityStatus)
  {
    $this->entityStatus = $entityStatus;
  }
  
  public function getEntityStatus()
  {
    return $this->entityStatus;
  }
}


class_alias(GuaranteedOrderStatus::class, 'Google_Service_DisplayVideo_GuaranteedOrderStatus');
