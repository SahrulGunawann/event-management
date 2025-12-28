<?php


namespace Google\Service\HangoutsChat;

class CompleteImportSpaceResponse extends \Google\Model
{
  protected $spaceType = Space::class;
  protected $spaceDataType = '';

  
  public function setSpace(Space $space)
  {
    $this->space = $space;
  }
  
  public function getSpace()
  {
    return $this->space;
  }
}


class_alias(CompleteImportSpaceResponse::class, 'Google_Service_HangoutsChat_CompleteImportSpaceResponse');
