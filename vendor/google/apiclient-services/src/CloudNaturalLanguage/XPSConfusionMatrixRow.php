<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSConfusionMatrixRow extends \Google\Collection
{
  protected $collection_key = 'exampleCount';
  
  public $count;
  
  public $exampleCount;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setExampleCount($exampleCount)
  {
    $this->exampleCount = $exampleCount;
  }
  
  public function getExampleCount()
  {
    return $this->exampleCount;
  }
}


class_alias(XPSConfusionMatrixRow::class, 'Google_Service_CloudNaturalLanguage_XPSConfusionMatrixRow');
