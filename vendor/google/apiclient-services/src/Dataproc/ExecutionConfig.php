<?php


namespace Google\Service\Dataproc;

class ExecutionConfig extends \Google\Collection
{
  protected $collection_key = 'networkTags';
  protected $authenticationConfigType = AuthenticationConfig::class;
  protected $authenticationConfigDataType = '';
  
  public $idleTtl;
  
  public $kmsKey;
  
  public $networkTags;
  
  public $networkUri;
  
  public $serviceAccount;
  
  public $stagingBucket;
  
  public $subnetworkUri;
  
  public $ttl;

  
  public function setAuthenticationConfig(AuthenticationConfig $authenticationConfig)
  {
    $this->authenticationConfig = $authenticationConfig;
  }
  
  public function getAuthenticationConfig()
  {
    return $this->authenticationConfig;
  }
  
  public function setIdleTtl($idleTtl)
  {
    $this->idleTtl = $idleTtl;
  }
  
  public function getIdleTtl()
  {
    return $this->idleTtl;
  }
  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
  
  public function setNetworkTags($networkTags)
  {
    $this->networkTags = $networkTags;
  }
  
  public function getNetworkTags()
  {
    return $this->networkTags;
  }
  
  public function setNetworkUri($networkUri)
  {
    $this->networkUri = $networkUri;
  }
  
  public function getNetworkUri()
  {
    return $this->networkUri;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setStagingBucket($stagingBucket)
  {
    $this->stagingBucket = $stagingBucket;
  }
  
  public function getStagingBucket()
  {
    return $this->stagingBucket;
  }
  
  public function setSubnetworkUri($subnetworkUri)
  {
    $this->subnetworkUri = $subnetworkUri;
  }
  
  public function getSubnetworkUri()
  {
    return $this->subnetworkUri;
  }
  
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
  }
}


class_alias(ExecutionConfig::class, 'Google_Service_Dataproc_ExecutionConfig');
