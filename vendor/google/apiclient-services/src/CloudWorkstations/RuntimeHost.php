<?php


namespace Google\Service\CloudWorkstations;

class RuntimeHost extends \Google\Model
{
  protected $gceInstanceHostType = GceInstanceHost::class;
  protected $gceInstanceHostDataType = '';

  
  public function setGceInstanceHost(GceInstanceHost $gceInstanceHost)
  {
    $this->gceInstanceHost = $gceInstanceHost;
  }
  
  public function getGceInstanceHost()
  {
    return $this->gceInstanceHost;
  }
}


class_alias(RuntimeHost::class, 'Google_Service_CloudWorkstations_RuntimeHost');
