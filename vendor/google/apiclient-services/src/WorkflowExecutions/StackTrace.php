<?php


namespace Google\Service\WorkflowExecutions;

class StackTrace extends \Google\Collection
{
  protected $collection_key = 'elements';
  protected $elementsType = StackTraceElement::class;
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


class_alias(StackTrace::class, 'Google_Service_WorkflowExecutions_StackTrace');
