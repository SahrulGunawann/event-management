<?php


namespace Google\Service\Datastream;

class Stream extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_NOT_STARTED = 'NOT_STARTED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_PAUSED = 'PAUSED';
  
  public const STATE_MAINTENANCE = 'MAINTENANCE';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_FAILED_PERMANENTLY = 'FAILED_PERMANENTLY';
  
  public const STATE_STARTING = 'STARTING';
  
  public const STATE_DRAINING = 'DRAINING';
  protected $collection_key = 'ruleSets';
  protected $backfillAllType = BackfillAllStrategy::class;
  protected $backfillAllDataType = '';
  protected $backfillNoneType = BackfillNoneStrategy::class;
  protected $backfillNoneDataType = '';
  
  public $createTime;
  
  public $customerManagedEncryptionKey;
  protected $destinationConfigType = DestinationConfig::class;
  protected $destinationConfigDataType = '';
  
  public $displayName;
  protected $errorsType = Error::class;
  protected $errorsDataType = 'array';
  
  public $labels;
  
  public $lastRecoveryTime;
  
  public $name;
  protected $ruleSetsType = RuleSet::class;
  protected $ruleSetsDataType = 'array';
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  protected $sourceConfigType = SourceConfig::class;
  protected $sourceConfigDataType = '';
  
  public $state;
  
  public $updateTime;

  
  public function setBackfillAll(BackfillAllStrategy $backfillAll)
  {
    $this->backfillAll = $backfillAll;
  }
  
  public function getBackfillAll()
  {
    return $this->backfillAll;
  }
  
  public function setBackfillNone(BackfillNoneStrategy $backfillNone)
  {
    $this->backfillNone = $backfillNone;
  }
  
  public function getBackfillNone()
  {
    return $this->backfillNone;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomerManagedEncryptionKey($customerManagedEncryptionKey)
  {
    $this->customerManagedEncryptionKey = $customerManagedEncryptionKey;
  }
  
  public function getCustomerManagedEncryptionKey()
  {
    return $this->customerManagedEncryptionKey;
  }
  
  public function setDestinationConfig(DestinationConfig $destinationConfig)
  {
    $this->destinationConfig = $destinationConfig;
  }
  
  public function getDestinationConfig()
  {
    return $this->destinationConfig;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLastRecoveryTime($lastRecoveryTime)
  {
    $this->lastRecoveryTime = $lastRecoveryTime;
  }
  
  public function getLastRecoveryTime()
  {
    return $this->lastRecoveryTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRuleSets($ruleSets)
  {
    $this->ruleSets = $ruleSets;
  }
  
  public function getRuleSets()
  {
    return $this->ruleSets;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setSourceConfig(SourceConfig $sourceConfig)
  {
    $this->sourceConfig = $sourceConfig;
  }
  
  public function getSourceConfig()
  {
    return $this->sourceConfig;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Stream::class, 'Google_Service_Datastream_Stream');
