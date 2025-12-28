<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1TlsInfoConfig extends \Google\Collection
{
  protected $collection_key = 'protocols';
  
  public $ciphers;
  
  public $clientAuthEnabled;
  protected $commonNameType = GoogleCloudApigeeV1CommonNameConfig::class;
  protected $commonNameDataType = '';
  
  public $enabled;
  
  public $enforce;
  
  public $ignoreValidationErrors;
  
  public $keyAlias;
  protected $keyAliasReferenceType = GoogleCloudApigeeV1KeyAliasReference::class;
  protected $keyAliasReferenceDataType = '';
  
  public $protocols;
  
  public $trustStore;

  
  public function setCiphers($ciphers)
  {
    $this->ciphers = $ciphers;
  }
  
  public function getCiphers()
  {
    return $this->ciphers;
  }
  
  public function setClientAuthEnabled($clientAuthEnabled)
  {
    $this->clientAuthEnabled = $clientAuthEnabled;
  }
  
  public function getClientAuthEnabled()
  {
    return $this->clientAuthEnabled;
  }
  
  public function setCommonName(GoogleCloudApigeeV1CommonNameConfig $commonName)
  {
    $this->commonName = $commonName;
  }
  
  public function getCommonName()
  {
    return $this->commonName;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setEnforce($enforce)
  {
    $this->enforce = $enforce;
  }
  
  public function getEnforce()
  {
    return $this->enforce;
  }
  
  public function setIgnoreValidationErrors($ignoreValidationErrors)
  {
    $this->ignoreValidationErrors = $ignoreValidationErrors;
  }
  
  public function getIgnoreValidationErrors()
  {
    return $this->ignoreValidationErrors;
  }
  
  public function setKeyAlias($keyAlias)
  {
    $this->keyAlias = $keyAlias;
  }
  
  public function getKeyAlias()
  {
    return $this->keyAlias;
  }
  
  public function setKeyAliasReference(GoogleCloudApigeeV1KeyAliasReference $keyAliasReference)
  {
    $this->keyAliasReference = $keyAliasReference;
  }
  
  public function getKeyAliasReference()
  {
    return $this->keyAliasReference;
  }
  
  public function setProtocols($protocols)
  {
    $this->protocols = $protocols;
  }
  
  public function getProtocols()
  {
    return $this->protocols;
  }
  
  public function setTrustStore($trustStore)
  {
    $this->trustStore = $trustStore;
  }
  
  public function getTrustStore()
  {
    return $this->trustStore;
  }
}


class_alias(GoogleCloudApigeeV1TlsInfoConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1TlsInfoConfig');
