<?php


namespace Google\Service\Slides;

class SlidesList extends \Google\Model
{
  
  public $listId;
  protected $nestingLevelType = NestingLevel::class;
  protected $nestingLevelDataType = 'map';

  
  public function setListId($listId)
  {
    $this->listId = $listId;
  }
  
  public function getListId()
  {
    return $this->listId;
  }
  
  public function setNestingLevel($nestingLevel)
  {
    $this->nestingLevel = $nestingLevel;
  }
  
  public function getNestingLevel()
  {
    return $this->nestingLevel;
  }
}


class_alias(SlidesList::class, 'Google_Service_Slides_SlidesList');
