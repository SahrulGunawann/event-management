<?php


namespace Google\Service\CloudNaturalLanguage;

class DependencyEdge extends \Google\Model
{
  
  public $headTokenIndex;
  
  public $label;

  
  public function setHeadTokenIndex($headTokenIndex)
  {
    $this->headTokenIndex = $headTokenIndex;
  }
  
  public function getHeadTokenIndex()
  {
    return $this->headTokenIndex;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
}


class_alias(DependencyEdge::class, 'Google_Service_CloudNaturalLanguage_DependencyEdge');
