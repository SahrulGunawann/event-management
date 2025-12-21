<?php


namespace Google\Service\Docs;

class Bullet extends \Google\Model
{
  
  public $listId;
  
  public $nestingLevel;
  protected $textStyleType = TextStyle::class;
  protected $textStyleDataType = '';

  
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
  
  public function setTextStyle(TextStyle $textStyle)
  {
    $this->textStyle = $textStyle;
  }
  
  public function getTextStyle()
  {
    return $this->textStyle;
  }
}


class_alias(Bullet::class, 'Google_Service_Docs_Bullet');
