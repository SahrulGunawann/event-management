<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1DoubleList extends \Google\Collection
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


class_alias(GoogleCloudDiscoveryengineV1DoubleList::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1DoubleList');
