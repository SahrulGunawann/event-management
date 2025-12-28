<?php


namespace Google\Service\Compute;

class VpnTunnelPhase1Algorithms extends \Google\Collection
{
  protected $collection_key = 'prf';
  
  public $dh;
  
  public $encryption;
  
  public $integrity;
  
  public $prf;

  
  public function setDh($dh)
  {
    $this->dh = $dh;
  }
  
  public function getDh()
  {
    return $this->dh;
  }
  
  public function setEncryption($encryption)
  {
    $this->encryption = $encryption;
  }
  
  public function getEncryption()
  {
    return $this->encryption;
  }
  
  public function setIntegrity($integrity)
  {
    $this->integrity = $integrity;
  }
  
  public function getIntegrity()
  {
    return $this->integrity;
  }
  
  public function setPrf($prf)
  {
    $this->prf = $prf;
  }
  
  public function getPrf()
  {
    return $this->prf;
  }
}


class_alias(VpnTunnelPhase1Algorithms::class, 'Google_Service_Compute_VpnTunnelPhase1Algorithms');
