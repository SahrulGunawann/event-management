<?php


namespace Google\Service\WorkloadManager;

class WorkloadProfileOverview extends \Google\Model
{
  protected $sapWorkloadOverviewType = SapWorkloadOverview::class;
  protected $sapWorkloadOverviewDataType = '';
  protected $sqlserverWorkloadOverviewType = SqlserverWorkloadOverview::class;
  protected $sqlserverWorkloadOverviewDataType = '';
  protected $threeTierWorkloadOverviewType = ThreeTierWorkloadOverview::class;
  protected $threeTierWorkloadOverviewDataType = '';

  
  public function setSapWorkloadOverview(SapWorkloadOverview $sapWorkloadOverview)
  {
    $this->sapWorkloadOverview = $sapWorkloadOverview;
  }
  
  public function getSapWorkloadOverview()
  {
    return $this->sapWorkloadOverview;
  }
  
  public function setSqlserverWorkloadOverview(SqlserverWorkloadOverview $sqlserverWorkloadOverview)
  {
    $this->sqlserverWorkloadOverview = $sqlserverWorkloadOverview;
  }
  
  public function getSqlserverWorkloadOverview()
  {
    return $this->sqlserverWorkloadOverview;
  }
  
  public function setThreeTierWorkloadOverview(ThreeTierWorkloadOverview $threeTierWorkloadOverview)
  {
    $this->threeTierWorkloadOverview = $threeTierWorkloadOverview;
  }
  
  public function getThreeTierWorkloadOverview()
  {
    return $this->threeTierWorkloadOverview;
  }
}


class_alias(WorkloadProfileOverview::class, 'Google_Service_WorkloadManager_WorkloadProfileOverview');
