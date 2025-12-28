<?php


namespace Google\Service\Docs;

class PositionedObjectPositioningSuggestionState extends \Google\Model
{
  
  public $layoutSuggested;
  
  public $leftOffsetSuggested;
  
  public $topOffsetSuggested;

  
  public function setLayoutSuggested($layoutSuggested)
  {
    $this->layoutSuggested = $layoutSuggested;
  }
  
  public function getLayoutSuggested()
  {
    return $this->layoutSuggested;
  }
  
  public function setLeftOffsetSuggested($leftOffsetSuggested)
  {
    $this->leftOffsetSuggested = $leftOffsetSuggested;
  }
  
  public function getLeftOffsetSuggested()
  {
    return $this->leftOffsetSuggested;
  }
  
  public function setTopOffsetSuggested($topOffsetSuggested)
  {
    $this->topOffsetSuggested = $topOffsetSuggested;
  }
  
  public function getTopOffsetSuggested()
  {
    return $this->topOffsetSuggested;
  }
}


class_alias(PositionedObjectPositioningSuggestionState::class, 'Google_Service_Docs_PositionedObjectPositioningSuggestionState');
