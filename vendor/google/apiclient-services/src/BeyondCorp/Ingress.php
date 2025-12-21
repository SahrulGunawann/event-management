<?php


namespace Google\Service\BeyondCorp;

class Ingress extends \Google\Model
{
  protected $configType = Config::class;
  protected $configDataType = '';

  
  public function setConfig(Config $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
}


class_alias(Ingress::class, 'Google_Service_BeyondCorp_Ingress');
