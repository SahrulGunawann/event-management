<?php


namespace Google\Service\ServiceConsumerManagement;

class DocumentationRule extends \Google\Model
{
  
  public $deprecationDescription;
  
  public $description;
  
  public $disableReplacementWords;
  
  public $selector;

  
  public function setDeprecationDescription($deprecationDescription)
  {
    $this->deprecationDescription = $deprecationDescription;
  }
  
  public function getDeprecationDescription()
  {
    return $this->deprecationDescription;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisableReplacementWords($disableReplacementWords)
  {
    $this->disableReplacementWords = $disableReplacementWords;
  }
  
  public function getDisableReplacementWords()
  {
    return $this->disableReplacementWords;
  }
  
  public function setSelector($selector)
  {
    $this->selector = $selector;
  }
  
  public function getSelector()
  {
    return $this->selector;
  }
}


class_alias(DocumentationRule::class, 'Google_Service_ServiceConsumerManagement_DocumentationRule');
