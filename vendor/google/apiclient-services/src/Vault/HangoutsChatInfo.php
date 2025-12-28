<?php


namespace Google\Service\Vault;

class HangoutsChatInfo extends \Google\Collection
{
  protected $collection_key = 'roomId';
  
  public $roomId;

  
  public function setRoomId($roomId)
  {
    $this->roomId = $roomId;
  }
  
  public function getRoomId()
  {
    return $this->roomId;
  }
}


class_alias(HangoutsChatInfo::class, 'Google_Service_Vault_HangoutsChatInfo');
