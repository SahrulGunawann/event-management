<?php


namespace Google\Service\Compute;

class AutoscalersScopedList extends \Google\Collection
{
  protected $collection_key = 'autoscalers';
  protected $autoscalersType = Autoscaler::class;
  protected $autoscalersDataType = 'array';
  protected $warningType = AutoscalersScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setAutoscalers($autoscalers)
  {
    $this->autoscalers = $autoscalers;
  }
  
  public function getAutoscalers()
  {
    return $this->autoscalers;
  }
  
  public function setWarning(AutoscalersScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(AutoscalersScopedList::class, 'Google_Service_Compute_AutoscalersScopedList');
