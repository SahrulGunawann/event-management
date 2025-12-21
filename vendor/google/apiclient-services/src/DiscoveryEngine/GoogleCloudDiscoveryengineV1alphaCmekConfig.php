<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaCmekConfig extends \Google\Collection
{
  
  public const NOTEBOOKLM_STATE_NOTEBOOK_LM_STATE_UNSPECIFIED = 'NOTEBOOK_LM_STATE_UNSPECIFIED';
  
  public const NOTEBOOKLM_STATE_NOTEBOOK_LM_NOT_READY = 'NOTEBOOK_LM_NOT_READY';
  
  public const NOTEBOOKLM_STATE_NOTEBOOK_LM_READY = 'NOTEBOOK_LM_READY';
  
  public const NOTEBOOKLM_STATE_NOTEBOOK_LM_NOT_ENABLED = 'NOTEBOOK_LM_NOT_ENABLED';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_KEY_ISSUE = 'KEY_ISSUE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_DELETE_FAILED = 'DELETE_FAILED';
  
  public const STATE_UNUSABLE = 'UNUSABLE';
  
  public const STATE_ACTIVE_ROTATING = 'ACTIVE_ROTATING';
  
  public const STATE_DELETED = 'DELETED';
  
  public const STATE_EXPIRED = 'EXPIRED';
  protected $collection_key = 'singleRegionKeys';
  
  public $isDefault;
  
  public $kmsKey;
  
  public $kmsKeyVersion;
  
  public $lastRotationTimestampMicros;
  
  public $name;
  
  public $notebooklmState;
  protected $singleRegionKeysType = GoogleCloudDiscoveryengineV1alphaSingleRegionKey::class;
  protected $singleRegionKeysDataType = 'array';
  
  public $state;

  
  public function setIsDefault($isDefault)
  {
    $this->isDefault = $isDefault;
  }
  
  public function getIsDefault()
  {
    return $this->isDefault;
  }
  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
  
  public function setKmsKeyVersion($kmsKeyVersion)
  {
    $this->kmsKeyVersion = $kmsKeyVersion;
  }
  
  public function getKmsKeyVersion()
  {
    return $this->kmsKeyVersion;
  }
  
  public function setLastRotationTimestampMicros($lastRotationTimestampMicros)
  {
    $this->lastRotationTimestampMicros = $lastRotationTimestampMicros;
  }
  
  public function getLastRotationTimestampMicros()
  {
    return $this->lastRotationTimestampMicros;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotebooklmState($notebooklmState)
  {
    $this->notebooklmState = $notebooklmState;
  }
  
  public function getNotebooklmState()
  {
    return $this->notebooklmState;
  }
  
  public function setSingleRegionKeys($singleRegionKeys)
  {
    $this->singleRegionKeys = $singleRegionKeys;
  }
  
  public function getSingleRegionKeys()
  {
    return $this->singleRegionKeys;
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


class_alias(GoogleCloudDiscoveryengineV1alphaCmekConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaCmekConfig');
