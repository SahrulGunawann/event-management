<?php


namespace Google\Service\Translate;

class Example extends \Google\Model
{
  
  public $name;
  
  public $sourceText;
  
  public $targetText;
  
  public $usage;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSourceText($sourceText)
  {
    $this->sourceText = $sourceText;
  }
  
  public function getSourceText()
  {
    return $this->sourceText;
  }
  
  public function setTargetText($targetText)
  {
    $this->targetText = $targetText;
  }
  
  public function getTargetText()
  {
    return $this->targetText;
  }
  
  public function setUsage($usage)
  {
    $this->usage = $usage;
  }
  
  public function getUsage()
  {
    return $this->usage;
  }
}


class_alias(Example::class, 'Google_Service_Translate_Example');
