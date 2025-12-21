<?php


namespace Google\Service\ContainerAnalysis;

class GrafeasV1beta1DiscoveryDetails extends \Google\Model
{
  protected $discoveredType = Discovered::class;
  protected $discoveredDataType = '';

  
  public function setDiscovered(Discovered $discovered)
  {
    $this->discovered = $discovered;
  }
  
  public function getDiscovered()
  {
    return $this->discovered;
  }
}


class_alias(GrafeasV1beta1DiscoveryDetails::class, 'Google_Service_ContainerAnalysis_GrafeasV1beta1DiscoveryDetails');
