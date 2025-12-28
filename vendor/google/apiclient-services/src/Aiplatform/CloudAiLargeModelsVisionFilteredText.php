<?php


namespace Google\Service\Aiplatform;

class CloudAiLargeModelsVisionFilteredText extends \Google\Model
{
  
  public $category;
  
  public $confidence;
  
  public $prompt;
  public $score;

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setPrompt($prompt)
  {
    $this->prompt = $prompt;
  }
  
  public function getPrompt()
  {
    return $this->prompt;
  }
  public function setScore($score)
  {
    $this->score = $score;
  }
  public function getScore()
  {
    return $this->score;
  }
}


class_alias(CloudAiLargeModelsVisionFilteredText::class, 'Google_Service_Aiplatform_CloudAiLargeModelsVisionFilteredText');
