<?php


namespace Google\Service\DisplayVideo;

class InventorySourceStatus extends \Google\Model
{
  
  public const CONFIG_STATUS_INVENTORY_SOURCE_CONFIG_STATUS_UNSPECIFIED = 'INVENTORY_SOURCE_CONFIG_STATUS_UNSPECIFIED';
  
  public const CONFIG_STATUS_INVENTORY_SOURCE_CONFIG_STATUS_PENDING = 'INVENTORY_SOURCE_CONFIG_STATUS_PENDING';
  
  public const CONFIG_STATUS_INVENTORY_SOURCE_CONFIG_STATUS_COMPLETED = 'INVENTORY_SOURCE_CONFIG_STATUS_COMPLETED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_UNSPECIFIED = 'ENTITY_STATUS_UNSPECIFIED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_ACTIVE = 'ENTITY_STATUS_ACTIVE';
  
  public const ENTITY_STATUS_ENTITY_STATUS_ARCHIVED = 'ENTITY_STATUS_ARCHIVED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_DRAFT = 'ENTITY_STATUS_DRAFT';
  
  public const ENTITY_STATUS_ENTITY_STATUS_PAUSED = 'ENTITY_STATUS_PAUSED';
  
  public const ENTITY_STATUS_ENTITY_STATUS_SCHEDULED_FOR_DELETION = 'ENTITY_STATUS_SCHEDULED_FOR_DELETION';
  
  public const SELLER_STATUS_ENTITY_STATUS_UNSPECIFIED = 'ENTITY_STATUS_UNSPECIFIED';
  
  public const SELLER_STATUS_ENTITY_STATUS_ACTIVE = 'ENTITY_STATUS_ACTIVE';
  
  public const SELLER_STATUS_ENTITY_STATUS_ARCHIVED = 'ENTITY_STATUS_ARCHIVED';
  
  public const SELLER_STATUS_ENTITY_STATUS_DRAFT = 'ENTITY_STATUS_DRAFT';
  
  public const SELLER_STATUS_ENTITY_STATUS_PAUSED = 'ENTITY_STATUS_PAUSED';
  
  public const SELLER_STATUS_ENTITY_STATUS_SCHEDULED_FOR_DELETION = 'ENTITY_STATUS_SCHEDULED_FOR_DELETION';
  
  public $configStatus;
  
  public $entityPauseReason;
  
  public $entityStatus;
  
  public $sellerPauseReason;
  
  public $sellerStatus;

  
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
  
  public function setSellerPauseReason($sellerPauseReason)
  {
    $this->sellerPauseReason = $sellerPauseReason;
  }
  
  public function getSellerPauseReason()
  {
    return $this->sellerPauseReason;
  }
  
  public function setSellerStatus($sellerStatus)
  {
    $this->sellerStatus = $sellerStatus;
  }
  
  public function getSellerStatus()
  {
    return $this->sellerStatus;
  }
}


class_alias(InventorySourceStatus::class, 'Google_Service_DisplayVideo_InventorySourceStatus');
