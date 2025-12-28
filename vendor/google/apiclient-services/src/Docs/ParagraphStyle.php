<?php


namespace Google\Service\Docs;

class ParagraphStyle extends \Google\Collection
{
  
  public const ALIGNMENT_ALIGNMENT_UNSPECIFIED = 'ALIGNMENT_UNSPECIFIED';
  
  public const ALIGNMENT_START = 'START';
  
  public const ALIGNMENT_CENTER = 'CENTER';
  
  public const ALIGNMENT_END = 'END';
  
  public const ALIGNMENT_JUSTIFIED = 'JUSTIFIED';
  
  public const DIRECTION_CONTENT_DIRECTION_UNSPECIFIED = 'CONTENT_DIRECTION_UNSPECIFIED';
  
  public const DIRECTION_LEFT_TO_RIGHT = 'LEFT_TO_RIGHT';
  
  public const DIRECTION_RIGHT_TO_LEFT = 'RIGHT_TO_LEFT';
  
  public const NAMED_STYLE_TYPE_NAMED_STYLE_TYPE_UNSPECIFIED = 'NAMED_STYLE_TYPE_UNSPECIFIED';
  
  public const NAMED_STYLE_TYPE_NORMAL_TEXT = 'NORMAL_TEXT';
  
  public const NAMED_STYLE_TYPE_TITLE = 'TITLE';
  
  public const NAMED_STYLE_TYPE_SUBTITLE = 'SUBTITLE';
  
  public const NAMED_STYLE_TYPE_HEADING_1 = 'HEADING_1';
  
  public const NAMED_STYLE_TYPE_HEADING_2 = 'HEADING_2';
  
  public const NAMED_STYLE_TYPE_HEADING_3 = 'HEADING_3';
  
  public const NAMED_STYLE_TYPE_HEADING_4 = 'HEADING_4';
  
  public const NAMED_STYLE_TYPE_HEADING_5 = 'HEADING_5';
  
  public const NAMED_STYLE_TYPE_HEADING_6 = 'HEADING_6';
  
  public const SPACING_MODE_SPACING_MODE_UNSPECIFIED = 'SPACING_MODE_UNSPECIFIED';
  
  public const SPACING_MODE_NEVER_COLLAPSE = 'NEVER_COLLAPSE';
  
  public const SPACING_MODE_COLLAPSE_LISTS = 'COLLAPSE_LISTS';
  protected $collection_key = 'tabStops';
  
  public $alignment;
  
  public $avoidWidowAndOrphan;
  protected $borderBetweenType = ParagraphBorder::class;
  protected $borderBetweenDataType = '';
  protected $borderBottomType = ParagraphBorder::class;
  protected $borderBottomDataType = '';
  protected $borderLeftType = ParagraphBorder::class;
  protected $borderLeftDataType = '';
  protected $borderRightType = ParagraphBorder::class;
  protected $borderRightDataType = '';
  protected $borderTopType = ParagraphBorder::class;
  protected $borderTopDataType = '';
  
  public $direction;
  
  public $headingId;
  protected $indentEndType = Dimension::class;
  protected $indentEndDataType = '';
  protected $indentFirstLineType = Dimension::class;
  protected $indentFirstLineDataType = '';
  protected $indentStartType = Dimension::class;
  protected $indentStartDataType = '';
  
  public $keepLinesTogether;
  
  public $keepWithNext;
  
  public $lineSpacing;
  
  public $namedStyleType;
  
  public $pageBreakBefore;
  protected $shadingType = Shading::class;
  protected $shadingDataType = '';
  protected $spaceAboveType = Dimension::class;
  protected $spaceAboveDataType = '';
  protected $spaceBelowType = Dimension::class;
  protected $spaceBelowDataType = '';
  
  public $spacingMode;
  protected $tabStopsType = TabStop::class;
  protected $tabStopsDataType = 'array';

  
  public function setAlignment($alignment)
  {
    $this->alignment = $alignment;
  }
  
  public function getAlignment()
  {
    return $this->alignment;
  }
  
  public function setAvoidWidowAndOrphan($avoidWidowAndOrphan)
  {
    $this->avoidWidowAndOrphan = $avoidWidowAndOrphan;
  }
  
  public function getAvoidWidowAndOrphan()
  {
    return $this->avoidWidowAndOrphan;
  }
  
  public function setBorderBetween(ParagraphBorder $borderBetween)
  {
    $this->borderBetween = $borderBetween;
  }
  
  public function getBorderBetween()
  {
    return $this->borderBetween;
  }
  
  public function setBorderBottom(ParagraphBorder $borderBottom)
  {
    $this->borderBottom = $borderBottom;
  }
  
  public function getBorderBottom()
  {
    return $this->borderBottom;
  }
  
  public function setBorderLeft(ParagraphBorder $borderLeft)
  {
    $this->borderLeft = $borderLeft;
  }
  
  public function getBorderLeft()
  {
    return $this->borderLeft;
  }
  
  public function setBorderRight(ParagraphBorder $borderRight)
  {
    $this->borderRight = $borderRight;
  }
  
  public function getBorderRight()
  {
    return $this->borderRight;
  }
  
  public function setBorderTop(ParagraphBorder $borderTop)
  {
    $this->borderTop = $borderTop;
  }
  
  public function getBorderTop()
  {
    return $this->borderTop;
  }
  
  public function setDirection($direction)
  {
    $this->direction = $direction;
  }
  
  public function getDirection()
  {
    return $this->direction;
  }
  
  public function setHeadingId($headingId)
  {
    $this->headingId = $headingId;
  }
  
  public function getHeadingId()
  {
    return $this->headingId;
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
  
  public function setKeepLinesTogether($keepLinesTogether)
  {
    $this->keepLinesTogether = $keepLinesTogether;
  }
  
  public function getKeepLinesTogether()
  {
    return $this->keepLinesTogether;
  }
  
  public function setKeepWithNext($keepWithNext)
  {
    $this->keepWithNext = $keepWithNext;
  }
  
  public function getKeepWithNext()
  {
    return $this->keepWithNext;
  }
  
  public function setLineSpacing($lineSpacing)
  {
    $this->lineSpacing = $lineSpacing;
  }
  
  public function getLineSpacing()
  {
    return $this->lineSpacing;
  }
  
  public function setNamedStyleType($namedStyleType)
  {
    $this->namedStyleType = $namedStyleType;
  }
  
  public function getNamedStyleType()
  {
    return $this->namedStyleType;
  }
  
  public function setPageBreakBefore($pageBreakBefore)
  {
    $this->pageBreakBefore = $pageBreakBefore;
  }
  
  public function getPageBreakBefore()
  {
    return $this->pageBreakBefore;
  }
  
  public function setShading(Shading $shading)
  {
    $this->shading = $shading;
  }
  
  public function getShading()
  {
    return $this->shading;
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
  
  public function setTabStops($tabStops)
  {
    $this->tabStops = $tabStops;
  }
  
  public function getTabStops()
  {
    return $this->tabStops;
  }
}


class_alias(ParagraphStyle::class, 'Google_Service_Docs_ParagraphStyle');
