<?php


namespace Google\Service\CloudDeploy;

class RouteDestinations extends \Google\Collection
{
  protected $collection_key = 'destinationIds';
  
  public $destinationIds;
  
  public $propagateService;

  
  public function setDestinationIds($destinationIds)
  {
    $this->destinationIds = $destinationIds;
  }
  
  public function getDestinationIds()
  {
    return $this->destinationIds;
  }
  
  public function setPropagateService($propagateService)
  {
    $this->propagateService = $propagateService;
  }
  
  public function getPropagateService()
  {
    return $this->propagateService;
  }
}


class_alias(RouteDestinations::class, 'Google_Service_CloudDeploy_RouteDestinations');
