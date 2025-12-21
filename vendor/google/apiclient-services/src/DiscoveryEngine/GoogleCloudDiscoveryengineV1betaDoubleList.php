<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaDoubleList extends \Google\Collection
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


class_alias(GoogleCloudDiscoveryengineV1betaDoubleList::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaDoubleList');
