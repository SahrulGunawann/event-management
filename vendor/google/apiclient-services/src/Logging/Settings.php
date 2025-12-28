<?php


namespace Google\Service\Logging;

class Settings extends \Google\Model
{
  protected $defaultSinkConfigType = DefaultSinkConfig::class;
  protected $defaultSinkConfigDataType = '';
  
  public $disableDefaultSink;
  
  public $kmsKeyName;
  
  public $kmsServiceAccountId;
  
  public $loggingServiceAccountId;
  
  public $name;
  
  public $storageLocation;

  
  public function setDefaultSinkConfig(DefaultSinkConfig $defaultSinkConfig)
  {
    $this->defaultSinkConfig = $defaultSinkConfig;
  }
  
  public function getDefaultSinkConfig()
  {
    return $this->defaultSinkConfig;
  }
  
  public function setDisableDefaultSink($disableDefaultSink)
  {
    $this->disableDefaultSink = $disableDefaultSink;
  }
  
  public function getDisableDefaultSink()
  {
    return $this->disableDefaultSink;
  }
  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setKmsServiceAccountId($kmsServiceAccountId)
  {
    $this->kmsServiceAccountId = $kmsServiceAccountId;
  }
  
  public function getKmsServiceAccountId()
  {
    return $this->kmsServiceAccountId;
  }
  
  public function setLoggingServiceAccountId($loggingServiceAccountId)
  {
    $this->loggingServiceAccountId = $loggingServiceAccountId;
  }
  
  public function getLoggingServiceAccountId()
  {
    return $this->loggingServiceAccountId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStorageLocation($storageLocation)
  {
    $this->storageLocation = $storageLocation;
  }
  
  public function getStorageLocation()
  {
    return $this->storageLocation;
  }
}


class_alias(Settings::class, 'Google_Service_Logging_Settings');
