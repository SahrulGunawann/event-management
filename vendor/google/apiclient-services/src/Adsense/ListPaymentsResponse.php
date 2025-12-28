<?php


namespace Google\Service\Adsense;

class ListPaymentsResponse extends \Google\Collection
{
  protected $collection_key = 'payments';
  protected $paymentsType = Payment::class;
  protected $paymentsDataType = 'array';

  
  public function setPayments($payments)
  {
    $this->payments = $payments;
  }
  
  public function getPayments()
  {
    return $this->payments;
  }
}


class_alias(ListPaymentsResponse::class, 'Google_Service_Adsense_ListPaymentsResponse');
