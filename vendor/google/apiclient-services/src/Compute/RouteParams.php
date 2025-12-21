<?php


namespace Google\Service\Compute;

class RouteParams extends \Google\Model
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


class_alias(RouteParams::class, 'Google_Service_Compute_RouteParams');
