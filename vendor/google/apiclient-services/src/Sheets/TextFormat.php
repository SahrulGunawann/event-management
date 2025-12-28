<?php


namespace Google\Service\Sheets;

class TextFormat extends \Google\Model
{
  
  public $bold;
  
  public $fontFamily;
  
  public $fontSize;
  protected $foregroundColorType = Color::class;
  protected $foregroundColorDataType = '';
  protected $foregroundColorStyleType = ColorStyle::class;
  protected $foregroundColorStyleDataType = '';
  
  public $italic;
  protected $linkType = Link::class;
  protected $linkDataType = '';
  
  public $strikethrough;
  
  public $underline;

  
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
  
  public function setFontSize($fontSize)
  {
    $this->fontSize = $fontSize;
  }
  
  public function getFontSize()
  {
    return $this->fontSize;
  }
  
  public function setForegroundColor(Color $foregroundColor)
  {
    $this->foregroundColor = $foregroundColor;
  }
  
  public function getForegroundColor()
  {
    return $this->foregroundColor;
  }
  
  public function setForegroundColorStyle(ColorStyle $foregroundColorStyle)
  {
    $this->foregroundColorStyle = $foregroundColorStyle;
  }
  
  public function getForegroundColorStyle()
  {
    return $this->foregroundColorStyle;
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
}


class_alias(TextFormat::class, 'Google_Service_Sheets_TextFormat');
