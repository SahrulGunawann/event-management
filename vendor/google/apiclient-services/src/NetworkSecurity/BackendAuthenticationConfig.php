<?php


namespace Google\Service\NetworkSecurity;

class BackendAuthenticationConfig extends \Google\Model
{
  
  public const WELL_KNOWN_ROOTS_WELL_KNOWN_ROOTS_UNSPECIFIED = 'WELL_KNOWN_ROOTS_UNSPECIFIED';
  
  public const WELL_KNOWN_ROOTS_NONE = 'NONE';
  
  public const WELL_KNOWN_ROOTS_PUBLIC_ROOTS = 'PUBLIC_ROOTS';
  
  public $clientCertificate;
  
  public $createTime;
  
  public $description;
  
  public $etag;
  
  public $labels;
  
  public $name;
  
  public $trustConfig;
  
  public $updateTime;
  
  public $wellKnownRoots;

  
  public function setClientCertificate($clientCertificate)
  {
    $this->clientCertificate = $clientCertificate;
  }
  
  public function getClientCertificate()
  {
    return $this->clientCertificate;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTrustConfig($trustConfig)
  {
    $this->trustConfig = $trustConfig;
  }
  
  public function getTrustConfig()
  {
    return $this->trustConfig;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setWellKnownRoots($wellKnownRoots)
  {
    $this->wellKnownRoots = $wellKnownRoots;
  }
  
  public function getWellKnownRoots()
  {
    return $this->wellKnownRoots;
  }
}


class_alias(BackendAuthenticationConfig::class, 'Google_Service_NetworkSecurity_BackendAuthenticationConfig');
