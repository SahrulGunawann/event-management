<?php


namespace Google\Service\SecretManager;

class AddSecretVersionRequest extends \Google\Model
{
  protected $payloadType = SecretPayload::class;
  protected $payloadDataType = '';

  
  public function setPayload(SecretPayload $payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
}


class_alias(AddSecretVersionRequest::class, 'Google_Service_SecretManager_AddSecretVersionRequest');
