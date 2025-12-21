<?php


namespace Google\Service\Compute;

class VpnTunnelPhase2Algorithms extends \Google\Collection
{
  protected $collection_key = 'pfs';
  
  public $encryption;
  
  public $integrity;
  
  public $pfs;

  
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
  
  public function setPfs($pfs)
  {
    $this->pfs = $pfs;
  }
  
  public function getPfs()
  {
    return $this->pfs;
  }
}


class_alias(VpnTunnelPhase2Algorithms::class, 'Google_Service_Compute_VpnTunnelPhase2Algorithms');
