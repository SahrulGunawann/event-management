<?php


namespace Google\Service\SmartDeviceManagement;

class GoogleHomeEnterpriseSdmV1ListRoomsResponse extends \Google\Collection
{
  protected $collection_key = 'rooms';
  protected $roomsType = GoogleHomeEnterpriseSdmV1Room::class;
  protected $roomsDataType = 'array';

  
  public function setRooms($rooms)
  {
    $this->rooms = $rooms;
  }
  
  public function getRooms()
  {
    return $this->rooms;
  }
}


class_alias(GoogleHomeEnterpriseSdmV1ListRoomsResponse::class, 'Google_Service_SmartDeviceManagement_GoogleHomeEnterpriseSdmV1ListRoomsResponse');
