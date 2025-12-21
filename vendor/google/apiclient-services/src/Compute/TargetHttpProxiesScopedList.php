<?php


namespace Google\Service\Compute;

class TargetHttpProxiesScopedList extends \Google\Collection
{
  protected $collection_key = 'targetHttpProxies';
  protected $targetHttpProxiesType = TargetHttpProxy::class;
  protected $targetHttpProxiesDataType = 'array';
  protected $warningType = TargetHttpProxiesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setTargetHttpProxies($targetHttpProxies)
  {
    $this->targetHttpProxies = $targetHttpProxies;
  }
  
  public function getTargetHttpProxies()
  {
    return $this->targetHttpProxies;
  }
  
  public function setWarning(TargetHttpProxiesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(TargetHttpProxiesScopedList::class, 'Google_Service_Compute_TargetHttpProxiesScopedList');
