<?php


namespace Google\Service\Baremetalsolution;

class QosPolicy extends \Google\Model
{
  
  public $bandwidthGbps;

  public function setBandwidthGbps($bandwidthGbps)
  {
    $this->bandwidthGbps = $bandwidthGbps;
  }
  public function getBandwidthGbps()
  {
    return $this->bandwidthGbps;
  }
}


class_alias(QosPolicy::class, 'Google_Service_Baremetalsolution_QosPolicy');
