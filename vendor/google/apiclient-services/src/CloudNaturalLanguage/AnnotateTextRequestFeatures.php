<?php


namespace Google\Service\CloudNaturalLanguage;

class AnnotateTextRequestFeatures extends \Google\Model
{
  
  public $classifyText;
  
  public $extractDocumentSentiment;
  
  public $extractEntities;
  
  public $moderateText;

  
  public function setClassifyText($classifyText)
  {
    $this->classifyText = $classifyText;
  }
  
  public function getClassifyText()
  {
    return $this->classifyText;
  }
  
  public function setExtractDocumentSentiment($extractDocumentSentiment)
  {
    $this->extractDocumentSentiment = $extractDocumentSentiment;
  }
  
  public function getExtractDocumentSentiment()
  {
    return $this->extractDocumentSentiment;
  }
  
  public function setExtractEntities($extractEntities)
  {
    $this->extractEntities = $extractEntities;
  }
  
  public function getExtractEntities()
  {
    return $this->extractEntities;
  }
  
  public function setModerateText($moderateText)
  {
    $this->moderateText = $moderateText;
  }
  
  public function getModerateText()
  {
    return $this->moderateText;
  }
}


class_alias(AnnotateTextRequestFeatures::class, 'Google_Service_CloudNaturalLanguage_AnnotateTextRequestFeatures');
