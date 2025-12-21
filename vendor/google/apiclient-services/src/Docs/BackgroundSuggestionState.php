<?php


namespace Google\Service\Docs;

class BackgroundSuggestionState extends \Google\Model
{
  
  public $backgroundColorSuggested;

  
  public function setBackgroundColorSuggested($backgroundColorSuggested)
  {
    $this->backgroundColorSuggested = $backgroundColorSuggested;
  }
  
  public function getBackgroundColorSuggested()
  {
    return $this->backgroundColorSuggested;
  }
}


class_alias(BackgroundSuggestionState::class, 'Google_Service_Docs_BackgroundSuggestionState');
