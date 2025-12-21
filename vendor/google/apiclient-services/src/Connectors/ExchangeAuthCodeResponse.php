<?php


namespace Google\Service\Connectors;

class ExchangeAuthCodeResponse extends \Google\Model
{
  protected $accessCredentialsType = AccessCredentials::class;
  protected $accessCredentialsDataType = '';
  
  public $metadata;

  
  public function setAccessCredentials(AccessCredentials $accessCredentials)
  {
    $this->accessCredentials = $accessCredentials;
  }
  
  public function getAccessCredentials()
  {
    return $this->accessCredentials;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(ExchangeAuthCodeResponse::class, 'Google_Service_Connectors_ExchangeAuthCodeResponse');
