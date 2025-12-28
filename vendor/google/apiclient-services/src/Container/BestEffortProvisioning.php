<?php


namespace Google\Service\Container;

class BestEffortProvisioning extends \Google\Model
{
  
  public $enabled;
  
  public $minProvisionNodes;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setMinProvisionNodes($minProvisionNodes)
  {
    $this->minProvisionNodes = $minProvisionNodes;
  }
  
  public function getMinProvisionNodes()
  {
    return $this->minProvisionNodes;
  }
}


class_alias(BestEffortProvisioning::class, 'Google_Service_Container_BestEffortProvisioning');
