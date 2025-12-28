<?php


namespace Google\Service\Container;

class DatabaseEncryption extends \Google\Collection
{
  
  public const CURRENT_STATE_CURRENT_STATE_UNSPECIFIED = 'CURRENT_STATE_UNSPECIFIED';
  
  public const CURRENT_STATE_CURRENT_STATE_ENCRYPTED = 'CURRENT_STATE_ENCRYPTED';
  
  public const CURRENT_STATE_CURRENT_STATE_DECRYPTED = 'CURRENT_STATE_DECRYPTED';
  
  public const CURRENT_STATE_CURRENT_STATE_ENCRYPTION_PENDING = 'CURRENT_STATE_ENCRYPTION_PENDING';
  
  public const CURRENT_STATE_CURRENT_STATE_ENCRYPTION_ERROR = 'CURRENT_STATE_ENCRYPTION_ERROR';
  
  public const CURRENT_STATE_CURRENT_STATE_DECRYPTION_PENDING = 'CURRENT_STATE_DECRYPTION_PENDING';
  
  public const CURRENT_STATE_CURRENT_STATE_DECRYPTION_ERROR = 'CURRENT_STATE_DECRYPTION_ERROR';
  
  public const STATE_UNKNOWN = 'UNKNOWN';
  
  public const STATE_ENCRYPTED = 'ENCRYPTED';
  
  public const STATE_DECRYPTED = 'DECRYPTED';
  protected $collection_key = 'lastOperationErrors';
  
  public $currentState;
  
  public $decryptionKeys;
  
  public $keyName;
  protected $lastOperationErrorsType = OperationError::class;
  protected $lastOperationErrorsDataType = 'array';
  
  public $state;

  
  public function setCurrentState($currentState)
  {
    $this->currentState = $currentState;
  }
  
  public function getCurrentState()
  {
    return $this->currentState;
  }
  
  public function setDecryptionKeys($decryptionKeys)
  {
    $this->decryptionKeys = $decryptionKeys;
  }
  
  public function getDecryptionKeys()
  {
    return $this->decryptionKeys;
  }
  
  public function setKeyName($keyName)
  {
    $this->keyName = $keyName;
  }
  
  public function getKeyName()
  {
    return $this->keyName;
  }
  
  public function setLastOperationErrors($lastOperationErrors)
  {
    $this->lastOperationErrors = $lastOperationErrors;
  }
  
  public function getLastOperationErrors()
  {
    return $this->lastOperationErrors;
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


class_alias(DatabaseEncryption::class, 'Google_Service_Container_DatabaseEncryption');
