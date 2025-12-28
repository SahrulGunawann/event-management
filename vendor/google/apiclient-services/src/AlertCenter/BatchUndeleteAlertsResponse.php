<?php


namespace Google\Service\AlertCenter;

class BatchUndeleteAlertsResponse extends \Google\Collection
{
  protected $collection_key = 'successAlertIds';
  protected $failedAlertStatusType = Status::class;
  protected $failedAlertStatusDataType = 'map';
  
  public $successAlertIds;

  
  public function setFailedAlertStatus($failedAlertStatus)
  {
    $this->failedAlertStatus = $failedAlertStatus;
  }
  
  public function getFailedAlertStatus()
  {
    return $this->failedAlertStatus;
  }
  
  public function setSuccessAlertIds($successAlertIds)
  {
    $this->successAlertIds = $successAlertIds;
  }
  
  public function getSuccessAlertIds()
  {
    return $this->successAlertIds;
  }
}


class_alias(BatchUndeleteAlertsResponse::class, 'Google_Service_AlertCenter_BatchUndeleteAlertsResponse');
