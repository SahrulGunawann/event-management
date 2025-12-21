<?php


namespace Google\Service\CloudKMS;

class EkmConnection extends \Google\Collection
{
  
  public const KEY_MANAGEMENT_MODE_KEY_MANAGEMENT_MODE_UNSPECIFIED = 'KEY_MANAGEMENT_MODE_UNSPECIFIED';
  
  public const KEY_MANAGEMENT_MODE_MANUAL = 'MANUAL';
  
  public const KEY_MANAGEMENT_MODE_CLOUD_KMS = 'CLOUD_KMS';
  protected $collection_key = 'serviceResolvers';
  
  public $createTime;
  
  public $cryptoSpacePath;
  
  public $etag;
  
  public $keyManagementMode;
  
  public $name;
  protected $serviceResolversType = ServiceResolver::class;
  protected $serviceResolversDataType = 'array';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCryptoSpacePath($cryptoSpacePath)
  {
    $this->cryptoSpacePath = $cryptoSpacePath;
  }
  
  public function getCryptoSpacePath()
  {
    return $this->cryptoSpacePath;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setKeyManagementMode($keyManagementMode)
  {
    $this->keyManagementMode = $keyManagementMode;
  }
  
  public function getKeyManagementMode()
  {
    return $this->keyManagementMode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServiceResolvers($serviceResolvers)
  {
    $this->serviceResolvers = $serviceResolvers;
  }
  
  public function getServiceResolvers()
  {
    return $this->serviceResolvers;
  }
}


class_alias(EkmConnection::class, 'Google_Service_CloudKMS_EkmConnection');
