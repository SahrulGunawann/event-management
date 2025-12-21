<?php


namespace Google\Service\Compute;

class BackendServiceParams extends \Google\Model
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


class_alias(BackendServiceParams::class, 'Google_Service_Compute_BackendServiceParams');
