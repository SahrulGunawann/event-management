<?php


namespace Google\Service\Vault;

class HeldHangoutsChatQuery extends \Google\Model
{
  
  public $includeRooms;

  
  public function setIncludeRooms($includeRooms)
  {
    $this->includeRooms = $includeRooms;
  }
  
  public function getIncludeRooms()
  {
    return $this->includeRooms;
  }
}


class_alias(HeldHangoutsChatQuery::class, 'Google_Service_Vault_HeldHangoutsChatQuery');
