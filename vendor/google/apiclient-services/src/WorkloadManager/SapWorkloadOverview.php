<?php


namespace Google\Service\WorkloadManager;

class SapWorkloadOverview extends \Google\Model
{
  
  public $appSid;
  
  public $dbSid;
  
  public $sapSystemId;

  
  public function setAppSid($appSid)
  {
    $this->appSid = $appSid;
  }
  
  public function getAppSid()
  {
    return $this->appSid;
  }
  
  public function setDbSid($dbSid)
  {
    $this->dbSid = $dbSid;
  }
  
  public function getDbSid()
  {
    return $this->dbSid;
  }
  
  public function setSapSystemId($sapSystemId)
  {
    $this->sapSystemId = $sapSystemId;
  }
  
  public function getSapSystemId()
  {
    return $this->sapSystemId;
  }
}


class_alias(SapWorkloadOverview::class, 'Google_Service_WorkloadManager_SapWorkloadOverview');
