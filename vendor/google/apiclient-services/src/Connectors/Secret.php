<?php


namespace Google\Service\Connectors;

class Secret extends \Google\Model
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


class_alias(Secret::class, 'Google_Service_Connectors_Secret');
