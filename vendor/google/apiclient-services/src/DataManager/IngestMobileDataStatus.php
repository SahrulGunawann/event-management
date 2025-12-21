<?php


namespace Google\Service\DataManager;

class IngestMobileDataStatus extends \Google\Model
{
  
  public $mobileIdCount;
  
  public $recordCount;

  
  public function setMobileIdCount($mobileIdCount)
  {
    $this->mobileIdCount = $mobileIdCount;
  }
  
  public function getMobileIdCount()
  {
    return $this->mobileIdCount;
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


class_alias(IngestMobileDataStatus::class, 'Google_Service_DataManager_IngestMobileDataStatus');
