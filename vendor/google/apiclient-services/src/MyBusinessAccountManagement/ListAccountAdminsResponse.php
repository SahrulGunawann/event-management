<?php


namespace Google\Service\MyBusinessAccountManagement;

class ListAccountAdminsResponse extends \Google\Collection
{
  protected $collection_key = 'accountAdmins';
  protected $accountAdminsType = Admin::class;
  protected $accountAdminsDataType = 'array';

  
  public function setAccountAdmins($accountAdmins)
  {
    $this->accountAdmins = $accountAdmins;
  }
  
  public function getAccountAdmins()
  {
    return $this->accountAdmins;
  }
}


class_alias(ListAccountAdminsResponse::class, 'Google_Service_MyBusinessAccountManagement_ListAccountAdminsResponse');
