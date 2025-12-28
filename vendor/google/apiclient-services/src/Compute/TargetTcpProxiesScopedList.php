<?php


namespace Google\Service\Compute;

class TargetTcpProxiesScopedList extends \Google\Collection
{
  protected $collection_key = 'targetTcpProxies';
  protected $targetTcpProxiesType = TargetTcpProxy::class;
  protected $targetTcpProxiesDataType = 'array';
  protected $warningType = TargetTcpProxiesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setTargetTcpProxies($targetTcpProxies)
  {
    $this->targetTcpProxies = $targetTcpProxies;
  }
  
  public function getTargetTcpProxies()
  {
    return $this->targetTcpProxies;
  }
  
  public function setWarning(TargetTcpProxiesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(TargetTcpProxiesScopedList::class, 'Google_Service_Compute_TargetTcpProxiesScopedList');
