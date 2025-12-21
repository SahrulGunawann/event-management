<?php


namespace Google\Service\SecretManager;

class EnableSecretVersionRequest extends \Google\Model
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


class_alias(EnableSecretVersionRequest::class, 'Google_Service_SecretManager_EnableSecretVersionRequest');
