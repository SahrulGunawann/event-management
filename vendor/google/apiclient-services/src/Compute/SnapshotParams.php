<?php


namespace Google\Service\Compute;

class SnapshotParams extends \Google\Model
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


class_alias(SnapshotParams::class, 'Google_Service_Compute_SnapshotParams');
