<?php


namespace Google\Service\TPU;

class AccessConfig extends \Google\Model
{
  
  public $externalIp;

  
  public function setExternalIp($externalIp)
  {
    $this->externalIp = $externalIp;
  }
  
  public function getExternalIp()
  {
    return $this->externalIp;
  }
}


class_alias(AccessConfig::class, 'Google_Service_TPU_AccessConfig');
