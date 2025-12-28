<?php


namespace Google\Service\HangoutsChat;

class SpaceDetails extends \Google\Model
{
  
  public $description;
  
  public $guidelines;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setGuidelines($guidelines)
  {
    $this->guidelines = $guidelines;
  }
  
  public function getGuidelines()
  {
    return $this->guidelines;
  }
}


class_alias(SpaceDetails::class, 'Google_Service_HangoutsChat_SpaceDetails');
