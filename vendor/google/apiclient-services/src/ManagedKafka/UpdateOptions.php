<?php


namespace Google\Service\ManagedKafka;

class UpdateOptions extends \Google\Model
{
  
  public $allowBrokerDownscaleOnClusterUpscale;

  
  public function setAllowBrokerDownscaleOnClusterUpscale($allowBrokerDownscaleOnClusterUpscale)
  {
    $this->allowBrokerDownscaleOnClusterUpscale = $allowBrokerDownscaleOnClusterUpscale;
  }
  
  public function getAllowBrokerDownscaleOnClusterUpscale()
  {
    return $this->allowBrokerDownscaleOnClusterUpscale;
  }
}


class_alias(UpdateOptions::class, 'Google_Service_ManagedKafka_UpdateOptions');
