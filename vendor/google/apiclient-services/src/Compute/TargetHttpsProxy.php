<?php


namespace Google\Service\Compute;

class TargetHttpsProxy extends \Google\Collection
{
  
  public const QUIC_OVERRIDE_DISABLE = 'DISABLE';
  
  public const QUIC_OVERRIDE_ENABLE = 'ENABLE';
  
  public const QUIC_OVERRIDE_NONE = 'NONE';
  
  public const TLS_EARLY_DATA_DISABLED = 'DISABLED';
  
  public const TLS_EARLY_DATA_PERMISSIVE = 'PERMISSIVE';
  
  public const TLS_EARLY_DATA_STRICT = 'STRICT';
  
  public const TLS_EARLY_DATA_UNRESTRICTED = 'UNRESTRICTED';
  protected $collection_key = 'sslCertificates';
  
  public $authorizationPolicy;
  
  public $certificateMap;
  
  public $creationTimestamp;
  
  public $description;
  
  public $fingerprint;
  
  public $httpKeepAliveTimeoutSec;
  
  public $id;
  
  public $kind;
  
  public $name;
  
  public $proxyBind;
  
  public $quicOverride;
  
  public $region;
  
  public $selfLink;
  
  public $serverTlsPolicy;
  
  public $sslCertificates;
  
  public $sslPolicy;
  
  public $tlsEarlyData;
  
  public $urlMap;

  
  public function setAuthorizationPolicy($authorizationPolicy)
  {
    $this->authorizationPolicy = $authorizationPolicy;
  }
  
  public function getAuthorizationPolicy()
  {
    return $this->authorizationPolicy;
  }
  
  public function setCertificateMap($certificateMap)
  {
    $this->certificateMap = $certificateMap;
  }
  
  public function getCertificateMap()
  {
    return $this->certificateMap;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setHttpKeepAliveTimeoutSec($httpKeepAliveTimeoutSec)
  {
    $this->httpKeepAliveTimeoutSec = $httpKeepAliveTimeoutSec;
  }
  
  public function getHttpKeepAliveTimeoutSec()
  {
    return $this->httpKeepAliveTimeoutSec;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProxyBind($proxyBind)
  {
    $this->proxyBind = $proxyBind;
  }
  
  public function getProxyBind()
  {
    return $this->proxyBind;
  }
  
  public function setQuicOverride($quicOverride)
  {
    $this->quicOverride = $quicOverride;
  }
  
  public function getQuicOverride()
  {
    return $this->quicOverride;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setServerTlsPolicy($serverTlsPolicy)
  {
    $this->serverTlsPolicy = $serverTlsPolicy;
  }
  
  public function getServerTlsPolicy()
  {
    return $this->serverTlsPolicy;
  }
  
  public function setSslCertificates($sslCertificates)
  {
    $this->sslCertificates = $sslCertificates;
  }
  
  public function getSslCertificates()
  {
    return $this->sslCertificates;
  }
  
  public function setSslPolicy($sslPolicy)
  {
    $this->sslPolicy = $sslPolicy;
  }
  
  public function getSslPolicy()
  {
    return $this->sslPolicy;
  }
  
  public function setTlsEarlyData($tlsEarlyData)
  {
    $this->tlsEarlyData = $tlsEarlyData;
  }
  
  public function getTlsEarlyData()
  {
    return $this->tlsEarlyData;
  }
  
  public function setUrlMap($urlMap)
  {
    $this->urlMap = $urlMap;
  }
  
  public function getUrlMap()
  {
    return $this->urlMap;
  }
}


class_alias(TargetHttpsProxy::class, 'Google_Service_Compute_TargetHttpsProxy');
