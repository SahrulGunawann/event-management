<?php


namespace Google\Service\CloudSearch;

class SpaceId extends \Google\Model
{
  
  public $spaceId;

  
  public function setSpaceId($spaceId)
  {
    $this->spaceId = $spaceId;
  }
  
  public function getSpaceId()
  {
    return $this->spaceId;
  }
}


class_alias(SpaceId::class, 'Google_Service_CloudSearch_SpaceId');
