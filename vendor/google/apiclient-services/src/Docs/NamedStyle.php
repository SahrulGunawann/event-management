<?php


namespace Google\Service\Docs;

class NamedStyle extends \Google\Model
{
  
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
  
  public $namedStyleType;
  protected $paragraphStyleType = ParagraphStyle::class;
  protected $paragraphStyleDataType = '';
  protected $textStyleType = TextStyle::class;
  protected $textStyleDataType = '';

  
  public function setNamedStyleType($namedStyleType)
  {
    $this->namedStyleType = $namedStyleType;
  }
  
  public function getNamedStyleType()
  {
    return $this->namedStyleType;
  }
  
  public function setParagraphStyle(ParagraphStyle $paragraphStyle)
  {
    $this->paragraphStyle = $paragraphStyle;
  }
  
  public function getParagraphStyle()
  {
    return $this->paragraphStyle;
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


class_alias(NamedStyle::class, 'Google_Service_Docs_NamedStyle');
