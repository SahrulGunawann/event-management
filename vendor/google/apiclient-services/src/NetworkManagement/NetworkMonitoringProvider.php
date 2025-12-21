<?php


namespace Google\Service\NetworkManagement;

class NetworkMonitoringProvider extends \Google\Collection
{
  protected $collection_key = 'errors';
  
  public $createTime;
  
  public $errors;
  
  public $name;
  
  public $providerType;
  
  public $providerUri;
  
  public $state;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProviderType($providerType)
  {
    $this->providerType = $providerType;
  }
  
  public function getProviderType()
  {
    return $this->providerType;
  }
  
  public function setProviderUri($providerUri)
  {
    $this->providerUri = $providerUri;
  }
  
  public function getProviderUri()
  {
    return $this->providerUri;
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


class_alias(NetworkMonitoringProvider::class, 'Google_Service_NetworkManagement_NetworkMonitoringProvider');
