<?php


namespace Google\Service\BeyondCorp;

class AllocatedConnection extends \Google\Model
{
  
  public $ingressPort;
  
  public $pscUri;

  
  public function setIngressPort($ingressPort)
  {
    $this->ingressPort = $ingressPort;
  }
  
  public function getIngressPort()
  {
    return $this->ingressPort;
  }
  
  public function setPscUri($pscUri)
  {
    $this->pscUri = $pscUri;
  }
  
  public function getPscUri()
  {
    return $this->pscUri;
  }
}


class_alias(AllocatedConnection::class, 'Google_Service_BeyondCorp_AllocatedConnection');
