<?php


namespace Google\Service\Dataflow;

class StragglerSummary extends \Google\Collection
{
  protected $collection_key = 'recentStragglers';
  protected $recentStragglersType = Straggler::class;
  protected $recentStragglersDataType = 'array';
  
  public $stragglerCauseCount;
  
  public $totalStragglerCount;

  
  public function setRecentStragglers($recentStragglers)
  {
    $this->recentStragglers = $recentStragglers;
  }
  
  public function getRecentStragglers()
  {
    return $this->recentStragglers;
  }
  
  public function setStragglerCauseCount($stragglerCauseCount)
  {
    $this->stragglerCauseCount = $stragglerCauseCount;
  }
  
  public function getStragglerCauseCount()
  {
    return $this->stragglerCauseCount;
  }
  
  public function setTotalStragglerCount($totalStragglerCount)
  {
    $this->totalStragglerCount = $totalStragglerCount;
  }
  
  public function getTotalStragglerCount()
  {
    return $this->totalStragglerCount;
  }
}


class_alias(StragglerSummary::class, 'Google_Service_Dataflow_StragglerSummary');
