<?php


namespace Google\Service\TPU;

class QueuedResourceState extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACCEPTED = 'ACCEPTED';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_SUSPENDING = 'SUSPENDING';
  
  public const STATE_SUSPENDED = 'SUSPENDED';
  
  public const STATE_WAITING_FOR_RESOURCES = 'WAITING_FOR_RESOURCES';
  
  public const STATE_INITIATOR_STATE_INITIATOR_UNSPECIFIED = 'STATE_INITIATOR_UNSPECIFIED';
  
  public const STATE_INITIATOR_USER = 'USER';
  
  public const STATE_INITIATOR_SERVICE = 'SERVICE';
  protected $acceptedDataType = AcceptedData::class;
  protected $acceptedDataDataType = '';
  protected $activeDataType = ActiveData::class;
  protected $activeDataDataType = '';
  protected $creatingDataType = CreatingData::class;
  protected $creatingDataDataType = '';
  protected $deletingDataType = DeletingData::class;
  protected $deletingDataDataType = '';
  protected $failedDataType = FailedData::class;
  protected $failedDataDataType = '';
  protected $provisioningDataType = ProvisioningData::class;
  protected $provisioningDataDataType = '';
  
  public $state;
  
  public $stateInitiator;
  protected $suspendedDataType = SuspendedData::class;
  protected $suspendedDataDataType = '';
  protected $suspendingDataType = SuspendingData::class;
  protected $suspendingDataDataType = '';

  
  public function setAcceptedData(AcceptedData $acceptedData)
  {
    $this->acceptedData = $acceptedData;
  }
  
  public function getAcceptedData()
  {
    return $this->acceptedData;
  }
  
  public function setActiveData(ActiveData $activeData)
  {
    $this->activeData = $activeData;
  }
  
  public function getActiveData()
  {
    return $this->activeData;
  }
  
  public function setCreatingData(CreatingData $creatingData)
  {
    $this->creatingData = $creatingData;
  }
  
  public function getCreatingData()
  {
    return $this->creatingData;
  }
  
  public function setDeletingData(DeletingData $deletingData)
  {
    $this->deletingData = $deletingData;
  }
  
  public function getDeletingData()
  {
    return $this->deletingData;
  }
  
  public function setFailedData(FailedData $failedData)
  {
    $this->failedData = $failedData;
  }
  
  public function getFailedData()
  {
    return $this->failedData;
  }
  
  public function setProvisioningData(ProvisioningData $provisioningData)
  {
    $this->provisioningData = $provisioningData;
  }
  
  public function getProvisioningData()
  {
    return $this->provisioningData;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateInitiator($stateInitiator)
  {
    $this->stateInitiator = $stateInitiator;
  }
  
  public function getStateInitiator()
  {
    return $this->stateInitiator;
  }
  
  public function setSuspendedData(SuspendedData $suspendedData)
  {
    $this->suspendedData = $suspendedData;
  }
  
  public function getSuspendedData()
  {
    return $this->suspendedData;
  }
  
  public function setSuspendingData(SuspendingData $suspendingData)
  {
    $this->suspendingData = $suspendingData;
  }
  
  public function getSuspendingData()
  {
    return $this->suspendingData;
  }
}


class_alias(QueuedResourceState::class, 'Google_Service_TPU_QueuedResourceState');
