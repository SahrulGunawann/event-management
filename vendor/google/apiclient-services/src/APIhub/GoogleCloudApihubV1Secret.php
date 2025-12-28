<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1Secret extends \Google\Model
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


class_alias(GoogleCloudApihubV1Secret::class, 'Google_Service_APIhub_GoogleCloudApihubV1Secret');
