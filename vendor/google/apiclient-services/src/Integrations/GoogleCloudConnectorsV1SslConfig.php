<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1SslConfig extends \Google\Collection
{
  
  public const CLIENT_CERT_TYPE_CERT_TYPE_UNSPECIFIED = 'CERT_TYPE_UNSPECIFIED';
  
  public const CLIENT_CERT_TYPE_PEM = 'PEM';
  
  public const SERVER_CERT_TYPE_CERT_TYPE_UNSPECIFIED = 'CERT_TYPE_UNSPECIFIED';
  
  public const SERVER_CERT_TYPE_PEM = 'PEM';
  
  public const TRUST_MODEL_PUBLIC = 'PUBLIC';
  
  public const TRUST_MODEL_PRIVATE = 'PRIVATE';
  
  public const TRUST_MODEL_INSECURE = 'INSECURE';
  
  public const TYPE_SSL_TYPE_UNSPECIFIED = 'SSL_TYPE_UNSPECIFIED';
  
  public const TYPE_TLS = 'TLS';
  
  public const TYPE_MTLS = 'MTLS';
  protected $collection_key = 'additionalVariables';
  protected $additionalVariablesType = GoogleCloudConnectorsV1ConfigVariable::class;
  protected $additionalVariablesDataType = 'array';
  
  public $clientCertType;
  protected $clientCertificateType = GoogleCloudConnectorsV1Secret::class;
  protected $clientCertificateDataType = '';
  protected $clientPrivateKeyType = GoogleCloudConnectorsV1Secret::class;
  protected $clientPrivateKeyDataType = '';
  protected $clientPrivateKeyPassType = GoogleCloudConnectorsV1Secret::class;
  protected $clientPrivateKeyPassDataType = '';
  protected $privateServerCertificateType = GoogleCloudConnectorsV1Secret::class;
  protected $privateServerCertificateDataType = '';
  
  public $serverCertType;
  
  public $trustModel;
  
  public $type;
  
  public $useSsl;

  
  public function setAdditionalVariables($additionalVariables)
  {
    $this->additionalVariables = $additionalVariables;
  }
  
  public function getAdditionalVariables()
  {
    return $this->additionalVariables;
  }
  
  public function setClientCertType($clientCertType)
  {
    $this->clientCertType = $clientCertType;
  }
  
  public function getClientCertType()
  {
    return $this->clientCertType;
  }
  
  public function setClientCertificate(GoogleCloudConnectorsV1Secret $clientCertificate)
  {
    $this->clientCertificate = $clientCertificate;
  }
  
  public function getClientCertificate()
  {
    return $this->clientCertificate;
  }
  
  public function setClientPrivateKey(GoogleCloudConnectorsV1Secret $clientPrivateKey)
  {
    $this->clientPrivateKey = $clientPrivateKey;
  }
  
  public function getClientPrivateKey()
  {
    return $this->clientPrivateKey;
  }
  
  public function setClientPrivateKeyPass(GoogleCloudConnectorsV1Secret $clientPrivateKeyPass)
  {
    $this->clientPrivateKeyPass = $clientPrivateKeyPass;
  }
  
  public function getClientPrivateKeyPass()
  {
    return $this->clientPrivateKeyPass;
  }
  
  public function setPrivateServerCertificate(GoogleCloudConnectorsV1Secret $privateServerCertificate)
  {
    $this->privateServerCertificate = $privateServerCertificate;
  }
  
  public function getPrivateServerCertificate()
  {
    return $this->privateServerCertificate;
  }
  
  public function setServerCertType($serverCertType)
  {
    $this->serverCertType = $serverCertType;
  }
  
  public function getServerCertType()
  {
    return $this->serverCertType;
  }
  
  public function setTrustModel($trustModel)
  {
    $this->trustModel = $trustModel;
  }
  
  public function getTrustModel()
  {
    return $this->trustModel;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUseSsl($useSsl)
  {
    $this->useSsl = $useSsl;
  }
  
  public function getUseSsl()
  {
    return $this->useSsl;
  }
}


class_alias(GoogleCloudConnectorsV1SslConfig::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1SslConfig');
