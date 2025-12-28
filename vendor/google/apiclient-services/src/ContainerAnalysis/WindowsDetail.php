<?php


namespace Google\Service\ContainerAnalysis;

class WindowsDetail extends \Google\Collection
{
  protected $collection_key = 'fixingKbs';
  
  public $cpeUri;
  
  public $description;
  protected $fixingKbsType = KnowledgeBase::class;
  protected $fixingKbsDataType = 'array';
  
  public $name;

  
  public function setCpeUri($cpeUri)
  {
    $this->cpeUri = $cpeUri;
  }
  
  public function getCpeUri()
  {
    return $this->cpeUri;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFixingKbs($fixingKbs)
  {
    $this->fixingKbs = $fixingKbs;
  }
  
  public function getFixingKbs()
  {
    return $this->fixingKbs;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(WindowsDetail::class, 'Google_Service_ContainerAnalysis_WindowsDetail');
