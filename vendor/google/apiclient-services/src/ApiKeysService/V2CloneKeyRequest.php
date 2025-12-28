<?php


namespace Google\Service\ApiKeysService;

class V2CloneKeyRequest extends \Google\Model
{
  
  public $keyId;

  
  public function setKeyId($keyId)
  {
    $this->keyId = $keyId;
  }
  
  public function getKeyId()
  {
    return $this->keyId;
  }
}


class_alias(V2CloneKeyRequest::class, 'Google_Service_ApiKeysService_V2CloneKeyRequest');
