<?php


namespace Google\Service\Docs;

class NestingLevel extends \Google\Model
{
  
  public const BULLET_ALIGNMENT_BULLET_ALIGNMENT_UNSPECIFIED = 'BULLET_ALIGNMENT_UNSPECIFIED';
  
  public const BULLET_ALIGNMENT_START = 'START';
  
  public const BULLET_ALIGNMENT_CENTER = 'CENTER';
  
  public const BULLET_ALIGNMENT_END = 'END';
  
  public const GLYPH_TYPE_GLYPH_TYPE_UNSPECIFIED = 'GLYPH_TYPE_UNSPECIFIED';
  
  public const GLYPH_TYPE_NONE = 'NONE';
  
  public const GLYPH_TYPE_DECIMAL = 'DECIMAL';
  
  public const GLYPH_TYPE_ZERO_DECIMAL = 'ZERO_DECIMAL';
  
  public const GLYPH_TYPE_UPPER_ALPHA = 'UPPER_ALPHA';
  
  public const GLYPH_TYPE_ALPHA = 'ALPHA';
  
  public const GLYPH_TYPE_UPPER_ROMAN = 'UPPER_ROMAN';
  
  public const GLYPH_TYPE_ROMAN = 'ROMAN';
  
  public $bulletAlignment;
  
  public $glyphFormat;
  
  public $glyphSymbol;
  
  public $glyphType;
  protected $indentFirstLineType = Dimension::class;
  protected $indentFirstLineDataType = '';
  protected $indentStartType = Dimension::class;
  protected $indentStartDataType = '';
  
  public $startNumber;
  protected $textStyleType = TextStyle::class;
  protected $textStyleDataType = '';

  
  public function setBulletAlignment($bulletAlignment)
  {
    $this->bulletAlignment = $bulletAlignment;
  }
  
  public function getBulletAlignment()
  {
    return $this->bulletAlignment;
  }
  
  public function setGlyphFormat($glyphFormat)
  {
    $this->glyphFormat = $glyphFormat;
  }
  
  public function getGlyphFormat()
  {
    return $this->glyphFormat;
  }
  
  public function setGlyphSymbol($glyphSymbol)
  {
    $this->glyphSymbol = $glyphSymbol;
  }
  
  public function getGlyphSymbol()
  {
    return $this->glyphSymbol;
  }
  
  public function setGlyphType($glyphType)
  {
    $this->glyphType = $glyphType;
  }
  
  public function getGlyphType()
  {
    return $this->glyphType;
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
  
  public function setStartNumber($startNumber)
  {
    $this->startNumber = $startNumber;
  }
  
  public function getStartNumber()
  {
    return $this->startNumber;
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


class_alias(NestingLevel::class, 'Google_Service_Docs_NestingLevel');
