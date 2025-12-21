<?php


namespace Google\Service\Compute;

class BackendBucketParams extends \Google\Model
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


class_alias(BackendBucketParams::class, 'Google_Service_Compute_BackendBucketParams');
