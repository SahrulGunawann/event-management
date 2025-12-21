<?php


namespace Google\Service\AlertCenter;

class BatchDeleteAlertsRequest extends \Google\Collection
{
  protected $collection_key = 'alertId';
  
  public $alertId;
  
  public $customerId;

  
  public function setAlertId($alertId)
  {
    $this->alertId = $alertId;
  }
  
  public function getAlertId()
  {
    return $this->alertId;
  }
  
  public function setCustomerId($customerId)
  {
    $this->customerId = $customerId;
  }
  
  public function getCustomerId()
  {
    return $this->customerId;
  }
}


class_alias(BatchDeleteAlertsRequest::class, 'Google_Service_AlertCenter_BatchDeleteAlertsRequest');
