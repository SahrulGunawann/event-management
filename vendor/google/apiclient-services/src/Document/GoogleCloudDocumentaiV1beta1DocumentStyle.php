<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta1DocumentStyle extends \Google\Model
{
  protected $backgroundColorType = GoogleTypeColor::class;
  protected $backgroundColorDataType = '';
  protected $colorType = GoogleTypeColor::class;
  protected $colorDataType = '';
  
  public $fontFamily;
  protected $fontSizeType = GoogleCloudDocumentaiV1beta1DocumentStyleFontSize::class;
  protected $fontSizeDataType = '';
  
  public $fontWeight;
  protected $textAnchorType = GoogleCloudDocumentaiV1beta1DocumentTextAnchor::class;
  protected $textAnchorDataType = '';
  
  public $textDecoration;
  
  public $textStyle;

  
  public function setBackgroundColor(GoogleTypeColor $backgroundColor)
  {
    $this->backgroundColor = $backgroundColor;
  }
  
  public function getBackgroundColor()
  {
    return $this->backgroundColor;
  }
  
  public function setColor(GoogleTypeColor $color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setFontFamily($fontFamily)
  {
    $this->fontFamily = $fontFamily;
  }
  
  public function getFontFamily()
  {
    return $this->fontFamily;
  }
  
  public function setFontSize(GoogleCloudDocumentaiV1beta1DocumentStyleFontSize $fontSize)
  {
    $this->fontSize = $fontSize;
  }
  
  public function getFontSize()
  {
    return $this->fontSize;
  }
  
  public function setFontWeight($fontWeight)
  {
    $this->fontWeight = $fontWeight;
  }
  
  public function getFontWeight()
  {
    return $this->fontWeight;
  }
  
  public function setTextAnchor(GoogleCloudDocumentaiV1beta1DocumentTextAnchor $textAnchor)
  {
    $this->textAnchor = $textAnchor;
  }
  
  public function getTextAnchor()
  {
    return $this->textAnchor;
  }
  
  public function setTextDecoration($textDecoration)
  {
    $this->textDecoration = $textDecoration;
  }
  
  public function getTextDecoration()
  {
    return $this->textDecoration;
  }
  
  public function setTextStyle($textStyle)
  {
    $this->textStyle = $textStyle;
  }
  
  public function getTextStyle()
  {
    return $this->textStyle;
  }
}


class_alias(GoogleCloudDocumentaiV1beta1DocumentStyle::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta1DocumentStyle');
