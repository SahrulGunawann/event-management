<?php


namespace Google\Service\Docs;

class SizeSuggestionState extends \Google\Model
{
  
  public $heightSuggested;
  
  public $widthSuggested;

  
  public function setHeightSuggested($heightSuggested)
  {
    $this->heightSuggested = $heightSuggested;
  }
  
  public function getHeightSuggested()
  {
    return $this->heightSuggested;
  }
  
  public function setWidthSuggested($widthSuggested)
  {
    $this->widthSuggested = $widthSuggested;
  }
  
  public function getWidthSuggested()
  {
    return $this->widthSuggested;
  }
}


class_alias(SizeSuggestionState::class, 'Google_Service_Docs_SizeSuggestionState');
