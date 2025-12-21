<?php


namespace Google\Service\CloudNaturalLanguage;

class ClassificationCategory extends \Google\Model
{
  
  public $confidence;
  
  public $name;
  
  public $severity;

  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
}


class_alias(ClassificationCategory::class, 'Google_Service_CloudNaturalLanguage_ClassificationCategory');
