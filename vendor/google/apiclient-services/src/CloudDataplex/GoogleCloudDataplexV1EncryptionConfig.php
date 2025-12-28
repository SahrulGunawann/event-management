<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1EncryptionConfig extends \Google\Model
{
  
  public const ENCRYPTION_STATE_ENCRYPTION_STATE_UNSPECIFIED = 'ENCRYPTION_STATE_UNSPECIFIED';
  
  public const ENCRYPTION_STATE_ENCRYPTING = 'ENCRYPTING';
  
  public const ENCRYPTION_STATE_COMPLETED = 'COMPLETED';
  
  public const ENCRYPTION_STATE_FAILED = 'FAILED';
  
  public $createTime;
  
  public $enableMetastoreEncryption;
  
  public $encryptionState;
  
  public $etag;
  protected $failureDetailsType = GoogleCloudDataplexV1EncryptionConfigFailureDetails::class;
  protected $failureDetailsDataType = '';
  
  public $key;
  
  public $name;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEnableMetastoreEncryption($enableMetastoreEncryption)
  {
    $this->enableMetastoreEncryption = $enableMetastoreEncryption;
  }
  
  public function getEnableMetastoreEncryption()
  {
    return $this->enableMetastoreEncryption;
  }
  
  public function setEncryptionState($encryptionState)
  {
    $this->encryptionState = $encryptionState;
  }
  
  public function getEncryptionState()
  {
    return $this->encryptionState;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setFailureDetails(GoogleCloudDataplexV1EncryptionConfigFailureDetails $failureDetails)
  {
    $this->failureDetails = $failureDetails;
  }
  
  public function getFailureDetails()
  {
    return $this->failureDetails;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(GoogleCloudDataplexV1EncryptionConfig::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1EncryptionConfig');
