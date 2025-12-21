<?php


namespace Google\Service\Compute;

class VpnTunnelCipherSuite extends \Google\Model
{
  protected $phase1Type = VpnTunnelPhase1Algorithms::class;
  protected $phase1DataType = '';
  protected $phase2Type = VpnTunnelPhase2Algorithms::class;
  protected $phase2DataType = '';

  
  public function setPhase1(VpnTunnelPhase1Algorithms $phase1)
  {
    $this->phase1 = $phase1;
  }
  
  public function getPhase1()
  {
    return $this->phase1;
  }
  
  public function setPhase2(VpnTunnelPhase2Algorithms $phase2)
  {
    $this->phase2 = $phase2;
  }
  
  public function getPhase2()
  {
    return $this->phase2;
  }
}


class_alias(VpnTunnelCipherSuite::class, 'Google_Service_Compute_VpnTunnelCipherSuite');
