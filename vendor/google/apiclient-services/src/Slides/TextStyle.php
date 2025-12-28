<?php


namespace Google\Service\Slides;

class TextStyle extends \Google\Model
{
  
  public const BASELINE_OFFSET_BASELINE_OFFSET_UNSPECIFIED = 'BASELINE_OFFSET_UNSPECIFIED';
  
  public const BASELINE_OFFSET_NONE = 'NONE';
  
  public const BASELINE_OFFSET_SUPERSCRIPT = 'SUPERSCRIPT';
  
  public const BASELINE_OFFSET_SUBSCRIPT = 'SUBSCRIPT';
  protected $backgroundColorType = OptionalColor::class;
  protected $backgroundColorDataType = '';
  
  public $baselineOffset;
  
  public $bold;
  
  public $fontFamily;
  protected $fontSizeType = Dimension::class;
  protected $fontSizeDataType = '';
  protected $foregroundColorType = OptionalColor::class;
  protected $foregroundColorDataType = '';
  
  public $italic;
  protected $linkType = Link::class;
  protected $linkDataType = '';
  
  public $smallCaps;
  
  public $strikethrough;
  
  public $underline;
  protected $weightedFontFamilyType = WeightedFontFamily::class;
  protected $weightedFontFamilyDataType = '';

  
  public function setBackgroundColor(OptionalColor $backgroundColor)
  {
    $this->backgroundColor = $backgroundColor;
  }
  
  public function getBackgroundColor()
  {
    return $this->backgroundColor;
  }
  
  public function setBaselineOffset($baselineOffset)
  {
    $this->baselineOffset = $baselineOffset;
  }
  
  public function getBaselineOffset()
  {
    return $this->baselineOffset;
  }
  
  public function setBold($bold)
  {
    $this->bold = $bold;
  }
  
  public function getBold()
  {
    return $this->bold;
  }
  
  public function setFontFamily($fontFamily)
  {
    $this->fontFamily = $fontFamily;
  }
  
  public function getFontFamily()
  {
    return $this->fontFamily;
  }
  
  public function setFontSize(Dimension $fontSize)
  {
    $this->fontSize = $fontSize;
  }
  
  public function getFontSize()
  {
    return $this->fontSize;
  }
  
  public function setForegroundColor(OptionalColor $foregroundColor)
  {
    $this->foregroundColor = $foregroundColor;
  }
  
  public function getForegroundColor()
  {
    return $this->foregroundColor;
  }
  
  public function setItalic($italic)
  {
    $this->italic = $italic;
  }
  
  public function getItalic()
  {
    return $this->italic;
  }
  
  public function setLink(Link $link)
  {
    $this->link = $link;
  }
  
  public function getLink()
  {
    return $this->link;
  }
  
  public function setSmallCaps($smallCaps)
  {
    $this->smallCaps = $smallCaps;
  }
  
  public function getSmallCaps()
  {
    return $this->smallCaps;
  }
  
  public function setStrikethrough($strikethrough)
  {
    $this->strikethrough = $strikethrough;
  }
  
  public function getStrikethrough()
  {
    return $this->strikethrough;
  }
  
  public function setUnderline($underline)
  {
    $this->underline = $underline;
  }
  
  public function getUnderline()
  {
    return $this->underline;
  }
  
  public function setWeightedFontFamily(WeightedFontFamily $weightedFontFamily)
  {
    $this->weightedFontFamily = $weightedFontFamily;
  }
  
  public function getWeightedFontFamily()
  {
    return $this->weightedFontFamily;
  }
}


class_alias(TextStyle::class, 'Google_Service_Slides_TextStyle');
