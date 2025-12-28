<?php


namespace Google\Service\HangoutsChat;

class UpdatedWidget extends \Google\Model
{
  protected $suggestionsType = SelectionItems::class;
  protected $suggestionsDataType = '';
  
  public $widget;

  
  public function setSuggestions(SelectionItems $suggestions)
  {
    $this->suggestions = $suggestions;
  }
  
  public function getSuggestions()
  {
    return $this->suggestions;
  }
  
  public function setWidget($widget)
  {
    $this->widget = $widget;
  }
  
  public function getWidget()
  {
    return $this->widget;
  }
}


class_alias(UpdatedWidget::class, 'Google_Service_HangoutsChat_UpdatedWidget');
