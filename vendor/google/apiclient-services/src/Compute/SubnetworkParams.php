<?php


namespace Google\Service\Compute;

class SubnetworkParams extends \Google\Model
{
  
  public $resourceManagerTags;

  
  public function setResourceManagerTags($resourceManagerTags)
  {
    $this->resourceManagerTags = $resourceManagerTags;
  }
  
  public function getResourceManagerTags()
  {
    return $this->resourceManagerTags;
  }
}


class_alias(SubnetworkParams::class, 'Google_Service_Compute_SubnetworkParams');
