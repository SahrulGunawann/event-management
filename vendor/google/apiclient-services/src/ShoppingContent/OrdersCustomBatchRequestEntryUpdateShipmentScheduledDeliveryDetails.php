<?php


namespace Google\Service\ShoppingContent;

class OrdersCustomBatchRequestEntryUpdateShipmentScheduledDeliveryDetails extends \Google\Model
{
  
  public $carrierPhoneNumber;
  
  public $scheduledDate;

  
  public function setCarrierPhoneNumber($carrierPhoneNumber)
  {
    $this->carrierPhoneNumber = $carrierPhoneNumber;
  }
  
  public function getCarrierPhoneNumber()
  {
    return $this->carrierPhoneNumber;
  }
  
  public function setScheduledDate($scheduledDate)
  {
    $this->scheduledDate = $scheduledDate;
  }
  
  public function getScheduledDate()
  {
    return $this->scheduledDate;
  }
}


class_alias(OrdersCustomBatchRequestEntryUpdateShipmentScheduledDeliveryDetails::class, 'Google_Service_ShoppingContent_OrdersCustomBatchRequestEntryUpdateShipmentScheduledDeliveryDetails');
