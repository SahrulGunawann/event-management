<?php


namespace Google\Service\Compute;

class DisksStopGroupAsyncReplicationResource extends \Google\Model
{
  
  public $resourcePolicy;

  
  public function setResourcePolicy($resourcePolicy)
  {
    $this->resourcePolicy = $resourcePolicy;
  }
  
  public function getResourcePolicy()
  {
    return $this->resourcePolicy;
  }
}


class_alias(DisksStopGroupAsyncReplicationResource::class, 'Google_Service_Compute_DisksStopGroupAsyncReplicationResource');
