<?php


namespace Google\Service\Docs;

class PositionedObjectPositioning extends \Google\Model
{
  
  public const LAYOUT_POSITIONED_OBJECT_LAYOUT_UNSPECIFIED = 'POSITIONED_OBJECT_LAYOUT_UNSPECIFIED';
  
  public const LAYOUT_WRAP_TEXT = 'WRAP_TEXT';
  
  public const LAYOUT_BREAK_LEFT = 'BREAK_LEFT';
  
  public const LAYOUT_BREAK_RIGHT = 'BREAK_RIGHT';
  
  public const LAYOUT_BREAK_LEFT_RIGHT = 'BREAK_LEFT_RIGHT';
  
  public const LAYOUT_IN_FRONT_OF_TEXT = 'IN_FRONT_OF_TEXT';
  
  public const LAYOUT_BEHIND_TEXT = 'BEHIND_TEXT';
  
  public $layout;
  protected $leftOffsetType = Dimension::class;
  protected $leftOffsetDataType = '';
  protected $topOffsetType = Dimension::class;
  protected $topOffsetDataType = '';

  
  public function setLayout($layout)
  {
    $this->layout = $layout;
  }
  
  public function getLayout()
  {
    return $this->layout;
  }
  
  public function setLeftOffset(Dimension $leftOffset)
  {
    $this->leftOffset = $leftOffset;
  }
  
  public function getLeftOffset()
  {
    return $this->leftOffset;
  }
  
  public function setTopOffset(Dimension $topOffset)
  {
    $this->topOffset = $topOffset;
  }
  
  public function getTopOffset()
  {
    return $this->topOffset;
  }
}


class_alias(PositionedObjectPositioning::class, 'Google_Service_Docs_PositionedObjectPositioning');
