<?php


namespace Google\Service\Storagetransfer;

class BandwidthLimit extends \Google\Model
{
  
  public $limitMbps;

  
  public function setLimitMbps($limitMbps)
  {
    $this->limitMbps = $limitMbps;
  }
  
  public function getLimitMbps()
  {
    return $this->limitMbps;
  }
}


class_alias(BandwidthLimit::class, 'Google_Service_Storagetransfer_BandwidthLimit');
