<?php


namespace Google\Service\Compute;

class FutureResourcesSpecTargetResources extends \Google\Model
{
  protected $aggregateResourcesType = FutureResourcesSpecAggregateResources::class;
  protected $aggregateResourcesDataType = '';
  protected $specificSkuResourcesType = FutureResourcesSpecSpecificSKUResources::class;
  protected $specificSkuResourcesDataType = '';

  
  public function setAggregateResources(FutureResourcesSpecAggregateResources $aggregateResources)
  {
    $this->aggregateResources = $aggregateResources;
  }
  
  public function getAggregateResources()
  {
    return $this->aggregateResources;
  }
  
  public function setSpecificSkuResources(FutureResourcesSpecSpecificSKUResources $specificSkuResources)
  {
    $this->specificSkuResources = $specificSkuResources;
  }
  
  public function getSpecificSkuResources()
  {
    return $this->specificSkuResources;
  }
}


class_alias(FutureResourcesSpecTargetResources::class, 'Google_Service_Compute_FutureResourcesSpecTargetResources');
