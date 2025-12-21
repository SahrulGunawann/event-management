<?php


namespace Google\Service\WorkloadManager;

class ThreeTierWorkloadOverview extends \Google\Model
{
  
  public $threeTierSystemId;

  
  public function setThreeTierSystemId($threeTierSystemId)
  {
    $this->threeTierSystemId = $threeTierSystemId;
  }
  
  public function getThreeTierSystemId()
  {
    return $this->threeTierSystemId;
  }
}


class_alias(ThreeTierWorkloadOverview::class, 'Google_Service_WorkloadManager_ThreeTierWorkloadOverview');
