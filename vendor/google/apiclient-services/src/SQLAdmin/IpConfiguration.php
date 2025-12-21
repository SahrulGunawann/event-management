<?php


namespace Google\Service\SQLAdmin;

class IpConfiguration extends \Google\Collection
{
  
  public const SERVER_CA_MODE_CA_MODE_UNSPECIFIED = 'CA_MODE_UNSPECIFIED';
  
  public const SERVER_CA_MODE_GOOGLE_MANAGED_INTERNAL_CA = 'GOOGLE_MANAGED_INTERNAL_CA';
  
  public const SERVER_CA_MODE_GOOGLE_MANAGED_CAS_CA = 'GOOGLE_MANAGED_CAS_CA';
  
  public const SERVER_CA_MODE_CUSTOMER_MANAGED_CAS_CA = 'CUSTOMER_MANAGED_CAS_CA';
  
  public const SERVER_CERTIFICATE_ROTATION_MODE_SERVER_CERTIFICATE_ROTATION_MODE_UNSPECIFIED = 'SERVER_CERTIFICATE_ROTATION_MODE_UNSPECIFIED';
  
  public const SERVER_CERTIFICATE_ROTATION_MODE_NO_AUTOMATIC_ROTATION = 'NO_AUTOMATIC_ROTATION';
  
  public const SERVER_CERTIFICATE_ROTATION_MODE_AUTOMATIC_ROTATION_DURING_MAINTENANCE = 'AUTOMATIC_ROTATION_DURING_MAINTENANCE';
  
  public const SSL_MODE_SSL_MODE_UNSPECIFIED = 'SSL_MODE_UNSPECIFIED';
  
  public const SSL_MODE_ALLOW_UNENCRYPTED_AND_ENCRYPTED = 'ALLOW_UNENCRYPTED_AND_ENCRYPTED';
  
  public const SSL_MODE_ENCRYPTED_ONLY = 'ENCRYPTED_ONLY';
  
  public const SSL_MODE_TRUSTED_CLIENT_CERTIFICATE_REQUIRED = 'TRUSTED_CLIENT_CERTIFICATE_REQUIRED';
  protected $collection_key = 'customSubjectAlternativeNames';
  
  public $allocatedIpRange;
  protected $authorizedNetworksType = AclEntry::class;
  protected $authorizedNetworksDataType = 'array';
  
  public $customSubjectAlternativeNames;
  
  public $enablePrivatePathForGoogleCloudServices;
  
  public $ipv4Enabled;
  
  public $privateNetwork;
  protected $pscConfigType = PscConfig::class;
  protected $pscConfigDataType = '';
  
  public $requireSsl;
  
  public $serverCaMode;
  
  public $serverCaPool;
  
  public $serverCertificateRotationMode;
  
  public $sslMode;

  
  public function setAllocatedIpRange($allocatedIpRange)
  {
    $this->allocatedIpRange = $allocatedIpRange;
  }
  
  public function getAllocatedIpRange()
  {
    return $this->allocatedIpRange;
  }
  
  public function setAuthorizedNetworks($authorizedNetworks)
  {
    $this->authorizedNetworks = $authorizedNetworks;
  }
  
  public function getAuthorizedNetworks()
  {
    return $this->authorizedNetworks;
  }
  
  public function setCustomSubjectAlternativeNames($customSubjectAlternativeNames)
  {
    $this->customSubjectAlternativeNames = $customSubjectAlternativeNames;
  }
  
  public function getCustomSubjectAlternativeNames()
  {
    return $this->customSubjectAlternativeNames;
  }
  
  public function setEnablePrivatePathForGoogleCloudServices($enablePrivatePathForGoogleCloudServices)
  {
    $this->enablePrivatePathForGoogleCloudServices = $enablePrivatePathForGoogleCloudServices;
  }
  
  public function getEnablePrivatePathForGoogleCloudServices()
  {
    return $this->enablePrivatePathForGoogleCloudServices;
  }
  
  public function setIpv4Enabled($ipv4Enabled)
  {
    $this->ipv4Enabled = $ipv4Enabled;
  }
  
  public function getIpv4Enabled()
  {
    return $this->ipv4Enabled;
  }
  
  public function setPrivateNetwork($privateNetwork)
  {
    $this->privateNetwork = $privateNetwork;
  }
  
  public function getPrivateNetwork()
  {
    return $this->privateNetwork;
  }
  
  public function setPscConfig(PscConfig $pscConfig)
  {
    $this->pscConfig = $pscConfig;
  }
  
  public function getPscConfig()
  {
    return $this->pscConfig;
  }
  
  public function setRequireSsl($requireSsl)
  {
    $this->requireSsl = $requireSsl;
  }
  
  public function getRequireSsl()
  {
    return $this->requireSsl;
  }
  
  public function setServerCaMode($serverCaMode)
  {
    $this->serverCaMode = $serverCaMode;
  }
  
  public function getServerCaMode()
  {
    return $this->serverCaMode;
  }
  
  public function setServerCaPool($serverCaPool)
  {
    $this->serverCaPool = $serverCaPool;
  }
  
  public function getServerCaPool()
  {
    return $this->serverCaPool;
  }
  
  public function setServerCertificateRotationMode($serverCertificateRotationMode)
  {
    $this->serverCertificateRotationMode = $serverCertificateRotationMode;
  }
  
  public function getServerCertificateRotationMode()
  {
    return $this->serverCertificateRotationMode;
  }
  
  public function setSslMode($sslMode)
  {
    $this->sslMode = $sslMode;
  }
  
  public function getSslMode()
  {
    return $this->sslMode;
  }
}


class_alias(IpConfiguration::class, 'Google_Service_SQLAdmin_IpConfiguration');
