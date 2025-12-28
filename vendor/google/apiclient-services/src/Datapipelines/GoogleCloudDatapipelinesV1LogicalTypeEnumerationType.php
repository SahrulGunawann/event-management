<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1LogicalTypeEnumerationType extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $values;

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudDatapipelinesV1LogicalTypeEnumerationType::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1LogicalTypeEnumerationType');
