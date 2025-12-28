<?php


namespace Google\Service\SecretManager;

class DisableSecretVersionRequest extends \Google\Model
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


class_alias(DisableSecretVersionRequest::class, 'Google_Service_SecretManager_DisableSecretVersionRequest');
