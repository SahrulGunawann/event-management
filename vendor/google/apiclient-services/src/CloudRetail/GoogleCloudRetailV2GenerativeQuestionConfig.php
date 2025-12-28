<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2GenerativeQuestionConfig extends \Google\Collection
{
  protected $collection_key = 'exampleValues';
  
  public $allowedInConversation;
  
  public $catalog;
  
  public $exampleValues;
  
  public $facet;
  
  public $finalQuestion;
  
  public $frequency;
  
  public $generatedQuestion;

  
  public function setAllowedInConversation($allowedInConversation)
  {
    $this->allowedInConversation = $allowedInConversation;
  }
  
  public function getAllowedInConversation()
  {
    return $this->allowedInConversation;
  }
  
  public function setCatalog($catalog)
  {
    $this->catalog = $catalog;
  }
  
  public function getCatalog()
  {
    return $this->catalog;
  }
  
  public function setExampleValues($exampleValues)
  {
    $this->exampleValues = $exampleValues;
  }
  
  public function getExampleValues()
  {
    return $this->exampleValues;
  }
  
  public function setFacet($facet)
  {
    $this->facet = $facet;
  }
  
  public function getFacet()
  {
    return $this->facet;
  }
  
  public function setFinalQuestion($finalQuestion)
  {
    $this->finalQuestion = $finalQuestion;
  }
  
  public function getFinalQuestion()
  {
    return $this->finalQuestion;
  }
  
  public function setFrequency($frequency)
  {
    $this->frequency = $frequency;
  }
  
  public function getFrequency()
  {
    return $this->frequency;
  }
  
  public function setGeneratedQuestion($generatedQuestion)
  {
    $this->generatedQuestion = $generatedQuestion;
  }
  
  public function getGeneratedQuestion()
  {
    return $this->generatedQuestion;
  }
}


class_alias(GoogleCloudRetailV2GenerativeQuestionConfig::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2GenerativeQuestionConfig');
