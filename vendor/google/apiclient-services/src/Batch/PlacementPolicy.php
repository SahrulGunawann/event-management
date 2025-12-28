<?php


namespace Google\Service\Batch;

class PlacementPolicy extends \Google\Model
{
  
  public $collocation;
  
  public $maxDistance;

  
  public function setCollocation($collocation)
  {
    $this->collocation = $collocation;
  }
  
  public function getCollocation()
  {
    return $this->collocation;
  }
  
  public function setMaxDistance($maxDistance)
  {
    $this->maxDistance = $maxDistance;
  }
  
  public function getMaxDistance()
  {
    return $this->maxDistance;
  }
}


class_alias(PlacementPolicy::class, 'Google_Service_Batch_PlacementPolicy');
