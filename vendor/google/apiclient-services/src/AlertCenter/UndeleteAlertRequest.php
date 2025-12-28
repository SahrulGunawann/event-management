<?php


namespace Google\Service\AlertCenter;

class UndeleteAlertRequest extends \Google\Model
{
  
  public $customerId;

  
  public function setCustomerId($customerId)
  {
    $this->customerId = $customerId;
  }
  
  public function getCustomerId()
  {
    return $this->customerId;
  }
}


class_alias(UndeleteAlertRequest::class, 'Google_Service_AlertCenter_UndeleteAlertRequest');
