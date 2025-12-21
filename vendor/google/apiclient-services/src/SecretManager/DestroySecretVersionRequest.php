<?php


namespace Google\Service\SecretManager;

class DestroySecretVersionRequest extends \Google\Model
{
  
  public $etag;

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
}


class_alias(DestroySecretVersionRequest::class, 'Google_Service_SecretManager_DestroySecretVersionRequest');
