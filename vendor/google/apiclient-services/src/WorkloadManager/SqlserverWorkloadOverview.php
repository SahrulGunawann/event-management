<?php


namespace Google\Service\WorkloadManager;

class SqlserverWorkloadOverview extends \Google\Collection
{
  protected $collection_key = 'availabilityGroup';
  
  public $availabilityGroup;
  
  public $sqlserverSystemId;

  
  public function setAvailabilityGroup($availabilityGroup)
  {
    $this->availabilityGroup = $availabilityGroup;
  }
  
  public function getAvailabilityGroup()
  {
    return $this->availabilityGroup;
  }
  
  public function setSqlserverSystemId($sqlserverSystemId)
  {
    $this->sqlserverSystemId = $sqlserverSystemId;
  }
  
  public function getSqlserverSystemId()
  {
    return $this->sqlserverSystemId;
  }
}


class_alias(SqlserverWorkloadOverview::class, 'Google_Service_WorkloadManager_SqlserverWorkloadOverview');
