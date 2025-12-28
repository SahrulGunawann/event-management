<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Metric extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $name;
  
  public $values;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudApigeeV1Metric::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Metric');
