<?php


namespace Google\Service\Compute;

class TargetHttpsProxiesSetQuicOverrideRequest extends \Google\Model
{
  
  public const QUIC_OVERRIDE_DISABLE = 'DISABLE';
  
  public const QUIC_OVERRIDE_ENABLE = 'ENABLE';
  
  public const QUIC_OVERRIDE_NONE = 'NONE';
  
  public $quicOverride;

  
  public function setQuicOverride($quicOverride)
  {
    $this->quicOverride = $quicOverride;
  }
  
  public function getQuicOverride()
  {
    return $this->quicOverride;
  }
}


class_alias(TargetHttpsProxiesSetQuicOverrideRequest::class, 'Google_Service_Compute_TargetHttpsProxiesSetQuicOverrideRequest');
