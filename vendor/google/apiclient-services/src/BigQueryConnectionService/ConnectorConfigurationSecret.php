<?php


namespace Google\Service\BigQueryConnectionService;

class ConnectorConfigurationSecret extends \Google\Model
{
  public const SECRET_TYPE_SECRET_TYPE_UNSPECIFIED = 'SECRET_TYPE_UNSPECIFIED';
  public const SECRET_TYPE_PLAINTEXT = 'PLAINTEXT';
  
  public $plaintext;
  
  public $secretType;

  
  public function setPlaintext($plaintext)
  {
    $this->plaintext = $plaintext;
  }
  
  public function getPlaintext()
  {
    return $this->plaintext;
  }
  
  public function setSecretType($secretType)
  {
    $this->secretType = $secretType;
  }
  
  public function getSecretType()
  {
    return $this->secretType;
  }
}


class_alias(ConnectorConfigurationSecret::class, 'Google_Service_BigQueryConnectionService_ConnectorConfigurationSecret');
