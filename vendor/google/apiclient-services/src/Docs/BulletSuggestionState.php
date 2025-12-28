<?php


namespace Google\Service\Docs;

class BulletSuggestionState extends \Google\Model
{
  
  public $listIdSuggested;
  
  public $nestingLevelSuggested;
  protected $textStyleSuggestionStateType = TextStyleSuggestionState::class;
  protected $textStyleSuggestionStateDataType = '';

  
  public function setListIdSuggested($listIdSuggested)
  {
    $this->listIdSuggested = $listIdSuggested;
  }
  
  public function getListIdSuggested()
  {
    return $this->listIdSuggested;
  }
  
  public function setNestingLevelSuggested($nestingLevelSuggested)
  {
    $this->nestingLevelSuggested = $nestingLevelSuggested;
  }
  
  public function getNestingLevelSuggested()
  {
    return $this->nestingLevelSuggested;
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


class_alias(BulletSuggestionState::class, 'Google_Service_Docs_BulletSuggestionState');
