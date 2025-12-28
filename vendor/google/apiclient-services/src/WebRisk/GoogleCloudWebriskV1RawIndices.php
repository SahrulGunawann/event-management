<?php


namespace Google\Service\WebRisk;

class GoogleCloudWebriskV1RawIndices extends \Google\Collection
{
  protected $collection_key = 'indices';
  
  public $indices;

  
  public function setIndices($indices)
  {
    $this->indices = $indices;
  }
  
  public function getIndices()
  {
    return $this->indices;
  }
}


class_alias(GoogleCloudWebriskV1RawIndices::class, 'Google_Service_WebRisk_GoogleCloudWebriskV1RawIndices');
