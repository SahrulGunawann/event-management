<?php


namespace Google\Service\Compute;

class TargetHttpsProxiesScopedList extends \Google\Collection
{
  protected $collection_key = 'targetHttpsProxies';
  protected $targetHttpsProxiesType = TargetHttpsProxy::class;
  protected $targetHttpsProxiesDataType = 'array';
  protected $warningType = TargetHttpsProxiesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setTargetHttpsProxies($targetHttpsProxies)
  {
    $this->targetHttpsProxies = $targetHttpsProxies;
  }
  
  public function getTargetHttpsProxies()
  {
    return $this->targetHttpsProxies;
  }
  
  public function setWarning(TargetHttpsProxiesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(TargetHttpsProxiesScopedList::class, 'Google_Service_Compute_TargetHttpsProxiesScopedList');
