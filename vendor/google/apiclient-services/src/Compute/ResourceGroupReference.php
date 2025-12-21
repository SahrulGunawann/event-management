<?php


namespace Google\Service\Compute;

class ResourceGroupReference extends \Google\Model
{
  
  public $group;

  
  public function setGroup($group)
  {
    $this->group = $group;
  }
  
  public function getGroup()
  {
    return $this->group;
  }
}


class_alias(ResourceGroupReference::class, 'Google_Service_Compute_ResourceGroupReference');
