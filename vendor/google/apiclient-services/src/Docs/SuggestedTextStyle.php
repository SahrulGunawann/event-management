<?php


namespace Google\Service\Docs;

class SuggestedTextStyle extends \Google\Model
{
  protected $textStyleType = TextStyle::class;
  protected $textStyleDataType = '';
  protected $textStyleSuggestionStateType = TextStyleSuggestionState::class;
  protected $textStyleSuggestionStateDataType = '';

  
  public function setTextStyle(TextStyle $textStyle)
  {
    $this->textStyle = $textStyle;
  }
  
  public function getTextStyle()
  {
    return $this->textStyle;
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


class_alias(SuggestedTextStyle::class, 'Google_Service_Docs_SuggestedTextStyle');
