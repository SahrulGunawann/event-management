<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1Secret extends \Google\Model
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


class_alias(GoogleCloudConnectorsV1Secret::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1Secret');
