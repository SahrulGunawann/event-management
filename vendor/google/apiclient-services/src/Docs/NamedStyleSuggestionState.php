<?php


namespace Google\Service\Docs;

class NamedStyleSuggestionState extends \Google\Model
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
  protected $paragraphStyleSuggestionStateType = ParagraphStyleSuggestionState::class;
  protected $paragraphStyleSuggestionStateDataType = '';
  protected $textStyleSuggestionStateType = TextStyleSuggestionState::class;
  protected $textStyleSuggestionStateDataType = '';

  
  public function setNamedStyleType($namedStyleType)
  {
    $this->namedStyleType = $namedStyleType;
  }
  
  public function getNamedStyleType()
  {
    return $this->namedStyleType;
  }
  
  public function setParagraphStyleSuggestionState(ParagraphStyleSuggestionState $paragraphStyleSuggestionState)
  {
    $this->paragraphStyleSuggestionState = $paragraphStyleSuggestionState;
  }
  
  public function getParagraphStyleSuggestionState()
  {
    return $this->paragraphStyleSuggestionState;
  }
  
  public function setTextStyleSuggestionState(TextStyleSuggestionState $textStyleSuggestionState)
  {
    $this->textStyleSuggestionState = $textStyleSuggestionState;
  }
  
  public function getTextStyleSuggestionState()
  {
    return $this->textStyleSuggestionState;
  }
}


class_alias(NamedStyleSuggestionState::class, 'Google_Service_Docs_NamedStyleSuggestionState');
