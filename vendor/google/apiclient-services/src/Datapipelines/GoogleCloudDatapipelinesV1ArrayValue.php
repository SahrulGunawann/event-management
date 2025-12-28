<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1ArrayValue extends \Google\Collection
{
  protected $collection_key = 'elements';
  protected $elementsType = GoogleCloudDatapipelinesV1FieldValue::class;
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


class_alias(GoogleCloudDatapipelinesV1ArrayValue::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1ArrayValue');
