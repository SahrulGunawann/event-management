<?php


namespace Google\Service\DataManager;

class IngestEventsStatus extends \Google\Model
{
  
  public $recordCount;

  
  public function setRecordCount($recordCount)
  {
    $this->recordCount = $recordCount;
  }
  
  public function getRecordCount()
  {
    return $this->recordCount;
  }
}


class_alias(IngestEventsStatus::class, 'Google_Service_DataManager_IngestEventsStatus');
