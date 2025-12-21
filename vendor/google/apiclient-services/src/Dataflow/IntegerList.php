<?php


namespace Google\Service\Dataflow;

class IntegerList extends \Google\Collection
{
  protected $collection_key = 'elements';
  protected $elementsType = SplitInt64::class;
  protected $elementsDataType = 'array';

  
  public function setElements($elements)
  {
    $this->elements = $elements;
  }
  
  public function getElements()
  {
    return $this->elements;
  }
}


class_alias(IntegerList::class, 'Google_Service_Dataflow_IntegerList');
