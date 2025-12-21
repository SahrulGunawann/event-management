<?php


namespace Google\Service\Bigquery;

class MaterializedViewStatus extends \Google\Model
{
  protected $lastRefreshStatusType = ErrorProto::class;
  protected $lastRefreshStatusDataType = '';
  
  public $refreshWatermark;

  
  public function setLastRefreshStatus(ErrorProto $lastRefreshStatus)
  {
    $this->lastRefreshStatus = $lastRefreshStatus;
  }
  
  public function getLastRefreshStatus()
  {
    return $this->lastRefreshStatus;
  }
  
  public function setRefreshWatermark($refreshWatermark)
  {
    $this->refreshWatermark = $refreshWatermark;
  }
  
  public function getRefreshWatermark()
  {
    return $this->refreshWatermark;
  }
}


class_alias(MaterializedViewStatus::class, 'Google_Service_Bigquery_MaterializedViewStatus');
