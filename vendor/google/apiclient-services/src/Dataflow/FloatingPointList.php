<?php


namespace Google\Service\Dataflow;

class FloatingPointList extends \Google\Collection
{
  protected $collection_key = 'elements';
  
  public $elements;

  public function setElements($elements)
  {
    $this->elements = $elements;
  }
  public function getElements()
  {
    return $this->elements;
  }
}


class_alias(FloatingPointList::class, 'Google_Service_Dataflow_FloatingPointList');
