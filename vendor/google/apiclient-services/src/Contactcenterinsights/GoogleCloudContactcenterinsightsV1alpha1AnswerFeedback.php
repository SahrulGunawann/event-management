<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1AnswerFeedback extends \Google\Model
{
  
  public const CORRECTNESS_LEVEL_CORRECTNESS_LEVEL_UNSPECIFIED = 'CORRECTNESS_LEVEL_UNSPECIFIED';
  
  public const CORRECTNESS_LEVEL_NOT_CORRECT = 'NOT_CORRECT';
  
  public const CORRECTNESS_LEVEL_PARTIALLY_CORRECT = 'PARTIALLY_CORRECT';
  
  public const CORRECTNESS_LEVEL_FULLY_CORRECT = 'FULLY_CORRECT';
  
  public $clicked;
  
  public $correctnessLevel;
  
  public $displayed;

  
  public function setClicked($clicked)
  {
    $this->clicked = $clicked;
  }
  
  public function getClicked()
  {
    return $this->clicked;
  }
  
  public function setCorrectnessLevel($correctnessLevel)
  {
    $this->correctnessLevel = $correctnessLevel;
  }
  
  public function getCorrectnessLevel()
  {
    return $this->correctnessLevel;
  }
  
  public function setDisplayed($displayed)
  {
    $this->displayed = $displayed;
  }
  
  public function getDisplayed()
  {
    return $this->displayed;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1AnswerFeedback::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1AnswerFeedback');
