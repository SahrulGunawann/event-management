<?php


namespace Google\Service\MyBusinessAccountManagement;

class TransferLocationRequest extends \Google\Model
{
  
  public $destinationAccount;

  
  public function setDestinationAccount($destinationAccount)
  {
    $this->destinationAccount = $destinationAccount;
  }
  
  public function getDestinationAccount()
  {
    return $this->destinationAccount;
  }
}


class_alias(TransferLocationRequest::class, 'Google_Service_MyBusinessAccountManagement_TransferLocationRequest');
