<?php


namespace Google\Service\Compute;

class TargetPoolsScopedList extends \Google\Collection
{
  protected $collection_key = 'targetPools';
  protected $targetPoolsType = TargetPool::class;
  protected $targetPoolsDataType = 'array';
  protected $warningType = TargetPoolsScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setTargetPools($targetPools)
  {
    $this->targetPools = $targetPools;
  }
  
  public function getTargetPools()
  {
    return $this->targetPools;
  }
  
  public function setWarning(TargetPoolsScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(TargetPoolsScopedList::class, 'Google_Service_Compute_TargetPoolsScopedList');
