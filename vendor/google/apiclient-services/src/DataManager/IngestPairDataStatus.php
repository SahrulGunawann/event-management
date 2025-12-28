<?php


namespace Google\Service\DataManager;

class IngestPairDataStatus extends \Google\Model
{
  
  public $pairIdCount;
  
  public $recordCount;

  
  public function setPairIdCount($pairIdCount)
  {
    $this->pairIdCount = $pairIdCount;
  }
  
  public function getPairIdCount()
  {
    return $this->pairIdCount;
  }
  
  public function setRecordCount($recordCount)
  {
    $this->recordCount = $recordCount;
  }
  
  public function getRecordCount()
  {
    return $this->recordCount;
  }
}


class_alias(IngestPairDataStatus::class, 'Google_Service_DataManager_IngestPairDataStatus');
