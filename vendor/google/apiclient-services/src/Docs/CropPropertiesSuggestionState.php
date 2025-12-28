<?php


namespace Google\Service\Docs;

class CropPropertiesSuggestionState extends \Google\Model
{
  
  public $angleSuggested;
  
  public $offsetBottomSuggested;
  
  public $offsetLeftSuggested;
  
  public $offsetRightSuggested;
  
  public $offsetTopSuggested;

  
  public function setAngleSuggested($angleSuggested)
  {
    $this->angleSuggested = $angleSuggested;
  }
  
  public function getAngleSuggested()
  {
    return $this->angleSuggested;
  }
  
  public function setOffsetBottomSuggested($offsetBottomSuggested)
  {
    $this->offsetBottomSuggested = $offsetBottomSuggested;
  }
  
  public function getOffsetBottomSuggested()
  {
    return $this->offsetBottomSuggested;
  }
  
  public function setOffsetLeftSuggested($offsetLeftSuggested)
  {
    $this->offsetLeftSuggested = $offsetLeftSuggested;
  }
  
  public function getOffsetLeftSuggested()
  {
    return $this->offsetLeftSuggested;
  }
  
  public function setOffsetRightSuggested($offsetRightSuggested)
  {
    $this->offsetRightSuggested = $offsetRightSuggested;
  }
  
  public function getOffsetRightSuggested()
  {
    return $this->offsetRightSuggested;
  }
  
  public function setOffsetTopSuggested($offsetTopSuggested)
  {
    $this->offsetTopSuggested = $offsetTopSuggested;
  }
  
  public function getOffsetTopSuggested()
  {
    return $this->offsetTopSuggested;
  }
}


class_alias(CropPropertiesSuggestionState::class, 'Google_Service_Docs_CropPropertiesSuggestionState');
