<?php


namespace Google\Service\CertificateManager;

class IPs extends \Google\Collection
{
  protected $collection_key = 'servingOnAltPorts';
  
  public $resolved;
  
  public $serving;
  
  public $servingOnAltPorts;

  
  public function setResolved($resolved)
  {
    $this->resolved = $resolved;
  }
  
  public function getResolved()
  {
    return $this->resolved;
  }
  
  public function setServing($serving)
  {
    $this->serving = $serving;
  }
  
  public function getServing()
  {
    return $this->serving;
  }
  
  public function setServingOnAltPorts($servingOnAltPorts)
  {
    $this->servingOnAltPorts = $servingOnAltPorts;
  }
  
  public function getServingOnAltPorts()
  {
    return $this->servingOnAltPorts;
  }
}


class_alias(IPs::class, 'Google_Service_CertificateManager_IPs');
