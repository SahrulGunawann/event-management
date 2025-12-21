<?php


namespace Google\Service\Compute;

class InstanceReference extends \Google\Model
{
  
  public $instance;

  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
}


class_alias(InstanceReference::class, 'Google_Service_Compute_InstanceReference');
