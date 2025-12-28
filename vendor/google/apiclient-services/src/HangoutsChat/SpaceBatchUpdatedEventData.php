<?php


namespace Google\Service\HangoutsChat;

class SpaceBatchUpdatedEventData extends \Google\Collection
{
  protected $collection_key = 'spaces';
  protected $spacesType = SpaceUpdatedEventData::class;
  protected $spacesDataType = 'array';

  
  public function setSpaces($spaces)
  {
    $this->spaces = $spaces;
  }
  
  public function getSpaces()
  {
    return $this->spaces;
  }
}


class_alias(SpaceBatchUpdatedEventData::class, 'Google_Service_HangoutsChat_SpaceBatchUpdatedEventData');
