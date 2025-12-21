<?php


namespace Google\Service\MyBusinessAccountManagement;

class ListLocationAdminsResponse extends \Google\Collection
{
  protected $collection_key = 'admins';
  protected $adminsType = Admin::class;
  protected $adminsDataType = 'array';

  
  public function setAdmins($admins)
  {
    $this->admins = $admins;
  }
  
  public function getAdmins()
  {
    return $this->admins;
  }
}


class_alias(ListLocationAdminsResponse::class, 'Google_Service_MyBusinessAccountManagement_ListLocationAdminsResponse');
