<?php


namespace Google\Service\SecretManager;

class AccessSecretVersionResponse extends \Google\Model
{
  
  public $name;
  protected $payloadType = SecretPayload::class;
  protected $payloadDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPayload(SecretPayload $payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
}


class_alias(AccessSecretVersionResponse::class, 'Google_Service_SecretManager_AccessSecretVersionResponse');
