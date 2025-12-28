<?php


namespace Google\Service\Vault;

class HangoutsChatOptions extends \Google\Model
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


class_alias(HangoutsChatOptions::class, 'Google_Service_Vault_HangoutsChatOptions');
