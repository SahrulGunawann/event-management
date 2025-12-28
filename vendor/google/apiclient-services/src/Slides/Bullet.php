<?php


namespace Google\Service\Slides;

class Bullet extends \Google\Model
{
  protected $bulletStyleType = TextStyle::class;
  protected $bulletStyleDataType = '';
  
  public $glyph;
  
  public $listId;
  
  public $nestingLevel;

  
  public function setBulletStyle(TextStyle $bulletStyle)
  {
    $this->bulletStyle = $bulletStyle;
  }
  
  public function getBulletStyle()
  {
    return $this->bulletStyle;
  }
  
  public function setGlyph($glyph)
  {
    $this->glyph = $glyph;
  }
  
  public function getGlyph()
  {
    return $this->glyph;
  }
  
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


class_alias(Bullet::class, 'Google_Service_Slides_Bullet');
