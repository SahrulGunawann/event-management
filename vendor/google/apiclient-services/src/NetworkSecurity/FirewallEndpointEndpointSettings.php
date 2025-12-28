<?php


namespace Google\Service\NetworkSecurity;

class FirewallEndpointEndpointSettings extends \Google\Model
{
  
  public $jumboFramesEnabled;

  
  public function setJumboFramesEnabled($jumboFramesEnabled)
  {
    $this->jumboFramesEnabled = $jumboFramesEnabled;
  }
  
  public function getJumboFramesEnabled()
  {
    return $this->jumboFramesEnabled;
  }
}


class_alias(FirewallEndpointEndpointSettings::class, 'Google_Service_NetworkSecurity_FirewallEndpointEndpointSettings');
