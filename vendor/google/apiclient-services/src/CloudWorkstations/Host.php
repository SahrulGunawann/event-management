<?php


namespace Google\Service\CloudWorkstations;

class Host extends \Google\Model
{
  protected $gceInstanceType = GceInstance::class;
  protected $gceInstanceDataType = '';

  
  public function setGceInstance(GceInstance $gceInstance)
  {
    $this->gceInstance = $gceInstance;
  }
  
  public function getGceInstance()
  {
    return $this->gceInstance;
  }
}


class_alias(Host::class, 'Google_Service_CloudWorkstations_Host');
