<?php


namespace Google\Service\Slides;

class ParagraphStyle extends \Google\Model
{
  
  public const ALIGNMENT_ALIGNMENT_UNSPECIFIED = 'ALIGNMENT_UNSPECIFIED';
  
  public const ALIGNMENT_START = 'START';
  
  public const ALIGNMENT_CENTER = 'CENTER';
  
  public const ALIGNMENT_END = 'END';
  
  public const ALIGNMENT_JUSTIFIED = 'JUSTIFIED';
  
  public const DIRECTION_TEXT_DIRECTION_UNSPECIFIED = 'TEXT_DIRECTION_UNSPECIFIED';
  
  public const DIRECTION_LEFT_TO_RIGHT = 'LEFT_TO_RIGHT';
  
  public const DIRECTION_RIGHT_TO_LEFT = 'RIGHT_TO_LEFT';
  
  public const SPACING_MODE_SPACING_MODE_UNSPECIFIED = 'SPACING_MODE_UNSPECIFIED';
  
  public const SPACING_MODE_NEVER_COLLAPSE = 'NEVER_COLLAPSE';
  
  public const SPACING_MODE_COLLAPSE_LISTS = 'COLLAPSE_LISTS';
  
  public $alignment;
  
  public $direction;
  protected $indentEndType = Dimension::class;
  protected $indentEndDataType = '';
  protected $indentFirstLineType = Dimension::class;
  protected $indentFirstLineDataType = '';
  protected $indentStartType = Dimension::class;
  protected $indentStartDataType = '';
  
  public $lineSpacing;
  protected $spaceAboveType = Dimension::class;
  protected $spaceAboveDataType = '';
  protected $spaceBelowType = Dimension::class;
  protected $spaceBelowDataType = '';
  
  public $spacingMode;

  
  public function setAlignment($alignment)
  {
    $this->alignment = $alignment;
  }
  
  public function getAlignment()
  {
    return $this->alignment;
  }
  
  public function setDirection($direction)
  {
    $this->direction = $direction;
  }
  
  public function getDirection()
  {
    return $this->direction;
  }
  
  public function setIndentEnd(Dimension $indentEnd)
  {
    $this->indentEnd = $indentEnd;
  }
  
  public function getIndentEnd()
  {
    return $this->indentEnd;
  }
  
  public function setIndentFirstLine(Dimension $indentFirstLine)
  {
    $this->indentFirstLine = $indentFirstLine;
  }
  
  public function getIndentFirstLine()
  {
    return $this->indentFirstLine;
  }
  
  public function setIndentStart(Dimension $indentStart)
  {
    $this->indentStart = $indentStart;
  }
  
  public function getIndentStart()
  {
    return $this->indentStart;
  }
  
  public function setLineSpacing($lineSpacing)
  {
    $this->lineSpacing = $lineSpacing;
  }
  
  public function getLineSpacing()
  {
    return $this->lineSpacing;
  }
  
  public function setSpaceAbove(Dimension $spaceAbove)
  {
    $this->spaceAbove = $spaceAbove;
  }
  
  public function getSpaceAbove()
  {
    return $this->spaceAbove;
  }
  
  public function setSpaceBelow(Dimension $spaceBelow)
  {
    $this->spaceBelow = $spaceBelow;
  }
  
  public function getSpaceBelow()
  {
    return $this->spaceBelow;
  }
  
  public function setSpacingMode($spacingMode)
  {
    $this->spacingMode = $spacingMode;
  }
  
  public function getSpacingMode()
  {
    return $this->spacingMode;
  }
}


class_alias(ParagraphStyle::class, 'Google_Service_Slides_ParagraphStyle');
