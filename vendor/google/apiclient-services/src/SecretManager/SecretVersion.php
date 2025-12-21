<?php


namespace Google\Service\SecretManager;

class SecretVersion extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ENABLED = 'ENABLED';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_DESTROYED = 'DESTROYED';
  
  public $clientSpecifiedPayloadChecksum;
  
  public $createTime;
  protected $customerManagedEncryptionType = CustomerManagedEncryptionStatus::class;
  protected $customerManagedEncryptionDataType = '';
  
  public $destroyTime;
  
  public $etag;
  
  public $name;
  protected $replicationStatusType = ReplicationStatus::class;
  protected $replicationStatusDataType = '';
  
  public $scheduledDestroyTime;
  
  public $state;

  
  public function setClientSpecifiedPayloadChecksum($clientSpecifiedPayloadChecksum)
  {
    $this->clientSpecifiedPayloadChecksum = $clientSpecifiedPayloadChecksum;
  }
  
  public function getClientSpecifiedPayloadChecksum()
  {
    return $this->clientSpecifiedPayloadChecksum;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomerManagedEncryption(CustomerManagedEncryptionStatus $customerManagedEncryption)
  {
    $this->customerManagedEncryption = $customerManagedEncryption;
  }
  
  public function getCustomerManagedEncryption()
  {
    return $this->customerManagedEncryption;
  }
  
  public function setDestroyTime($destroyTime)
  {
    $this->destroyTime = $destroyTime;
  }
  
  public function getDestroyTime()
  {
    return $this->destroyTime;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReplicationStatus(ReplicationStatus $replicationStatus)
  {
    $this->replicationStatus = $replicationStatus;
  }
  
  public function getReplicationStatus()
  {
    return $this->replicationStatus;
  }
  
  public function setScheduledDestroyTime($scheduledDestroyTime)
  {
    $this->scheduledDestroyTime = $scheduledDestroyTime;
  }
  
  public function getScheduledDestroyTime()
  {
    return $this->scheduledDestroyTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(SecretVersion::class, 'Google_Service_SecretManager_SecretVersion');
