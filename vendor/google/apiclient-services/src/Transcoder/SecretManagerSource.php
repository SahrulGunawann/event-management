<?php


namespace Google\Service\Transcoder;

class SecretManagerSource extends \Google\Model
{
  
  public $secretVersion;

  
  public function setSecretVersion($secretVersion)
  {
    $this->secretVersion = $secretVersion;
  }
  
  public function getSecretVersion()
  {
    return $this->secretVersion;
  }
}


class_alias(SecretManagerSource::class, 'Google_Service_Transcoder_SecretManagerSource');
