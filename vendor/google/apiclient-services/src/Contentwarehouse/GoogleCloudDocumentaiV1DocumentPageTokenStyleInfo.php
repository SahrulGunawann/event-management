<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentPageTokenStyleInfo extends \Google\Model
{
  protected $backgroundColorType = GoogleTypeColor::class;
  protected $backgroundColorDataType = '';
  
  public $bold;
  
  public $fontSize;
  
  public $fontType;
  
  public $fontWeight;
  
  public $handwritten;
  
  public $italic;
  
  public $letterSpacing;
  
  public $pixelFontSize;
  
  public $smallcaps;
  
  public $strikeout;
  
  public $subscript;
  
  public $superscript;
  protected $textColorType = GoogleTypeColor::class;
  protected $textColorDataType = '';
  
  public $underlined;

  
  public function setBackgroundColor(GoogleTypeColor $backgroundColor)
  {
    $this->backgroundColor = $backgroundColor;
  }
  
  public function getBackgroundColor()
  {
    return $this->backgroundColor;
  }
  
  public function setBold($bold)
  {
    $this->bold = $bold;
  }
  
  public function getBold()
  {
    return $this->bold;
  }
  
  public function setFontSize($fontSize)
  {
    $this->fontSize = $fontSize;
  }
  
  public function getFontSize()
  {
    return $this->fontSize;
  }
  
  public function setFontType($fontType)
  {
    $this->fontType = $fontType;
  }
  
  public function getFontType()
  {
    return $this->fontType;
  }
  
  public function setFontWeight($fontWeight)
  {
    $this->fontWeight = $fontWeight;
  }
  
  public function getFontWeight()
  {
    return $this->fontWeight;
  }
  
  public function setHandwritten($handwritten)
  {
    $this->handwritten = $handwritten;
  }
  
  public function getHandwritten()
  {
    return $this->handwritten;
  }
  
  public function setItalic($italic)
  {
    $this->italic = $italic;
  }
  
  public function getItalic()
  {
    return $this->italic;
  }
  public function setLetterSpacing($letterSpacing)
  {
    $this->letterSpacing = $letterSpacing;
  }
  public function getLetterSpacing()
  {
    return $this->letterSpacing;
  }
  public function setPixelFontSize($pixelFontSize)
  {
    $this->pixelFontSize = $pixelFontSize;
  }
  public function getPixelFontSize()
  {
    return $this->pixelFontSize;
  }
  
  public function setSmallcaps($smallcaps)
  {
    $this->smallcaps = $smallcaps;
  }
  
  public function getSmallcaps()
  {
    return $this->smallcaps;
  }
  
  public function setStrikeout($strikeout)
  {
    $this->strikeout = $strikeout;
  }
  
  public function getStrikeout()
  {
    return $this->strikeout;
  }
  
  public function setSubscript($subscript)
  {
    $this->subscript = $subscript;
  }
  
  public function getSubscript()
  {
    return $this->subscript;
  }
  
  public function setSuperscript($superscript)
  {
    $this->superscript = $superscript;
  }
  
  public function getSuperscript()
  {
    return $this->superscript;
  }
  
  public function setTextColor(GoogleTypeColor $textColor)
  {
    $this->textColor = $textColor;
  }
  
  public function getTextColor()
  {
    return $this->textColor;
  }
  
  public function setUnderlined($underlined)
  {
    $this->underlined = $underlined;
  }
  
  public function getUnderlined()
  {
    return $this->underlined;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentPageTokenStyleInfo::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentPageTokenStyleInfo');
