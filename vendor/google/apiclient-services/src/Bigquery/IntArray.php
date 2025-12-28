<?php


namespace Google\Service\Bigquery;

class IntArray extends \Google\Collection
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


class_alias(IntArray::class, 'Google_Service_Bigquery_IntArray');
