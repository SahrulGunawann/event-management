<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1TotalMemoryEncryptionInfo extends \Google\Model
{
  
  public const ENCRYPTION_ALGORITHM_MEMORY_ENCRYPTION_ALGORITHM_UNSPECIFIED = 'MEMORY_ENCRYPTION_ALGORITHM_UNSPECIFIED';
  
  public const ENCRYPTION_ALGORITHM_MEMORY_ENCRYPTION_ALGORITHM_UNKNOWN = 'MEMORY_ENCRYPTION_ALGORITHM_UNKNOWN';
  
  public const ENCRYPTION_ALGORITHM_MEMORY_ENCRYPTION_ALGORITHM_AES_XTS_128 = 'MEMORY_ENCRYPTION_ALGORITHM_AES_XTS_128';
  
  public const ENCRYPTION_ALGORITHM_MEMORY_ENCRYPTION_ALGORITHM_AES_XTS_256 = 'MEMORY_ENCRYPTION_ALGORITHM_AES_XTS_256';
  
  public const ENCRYPTION_STATE_MEMORY_ENCRYPTION_STATE_UNSPECIFIED = 'MEMORY_ENCRYPTION_STATE_UNSPECIFIED';
  
  public const ENCRYPTION_STATE_MEMORY_ENCRYPTION_STATE_UNKNOWN = 'MEMORY_ENCRYPTION_STATE_UNKNOWN';
  
  public const ENCRYPTION_STATE_MEMORY_ENCRYPTION_STATE_DISABLED = 'MEMORY_ENCRYPTION_STATE_DISABLED';
  
  public const ENCRYPTION_STATE_MEMORY_ENCRYPTION_STATE_TME = 'MEMORY_ENCRYPTION_STATE_TME';
  
  public const ENCRYPTION_STATE_MEMORY_ENCRYPTION_STATE_MKTME = 'MEMORY_ENCRYPTION_STATE_MKTME';
  
  public $encryptionAlgorithm;
  
  public $encryptionState;
  
  public $keyLength;
  
  public $maxKeys;

  
  public function setEncryptionAlgorithm($encryptionAlgorithm)
  {
    $this->encryptionAlgorithm = $encryptionAlgorithm;
  }
  
  public function getEncryptionAlgorithm()
  {
    return $this->encryptionAlgorithm;
  }
  
  public function setEncryptionState($encryptionState)
  {
    $this->encryptionState = $encryptionState;
  }
  
  public function getEncryptionState()
  {
    return $this->encryptionState;
  }
  
  public function setKeyLength($keyLength)
  {
    $this->keyLength = $keyLength;
  }
  
  public function getKeyLength()
  {
    return $this->keyLength;
  }
  
  public function setMaxKeys($maxKeys)
  {
    $this->maxKeys = $maxKeys;
  }
  
  public function getMaxKeys()
  {
    return $this->maxKeys;
  }
}


class_alias(GoogleChromeManagementV1TotalMemoryEncryptionInfo::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1TotalMemoryEncryptionInfo');
