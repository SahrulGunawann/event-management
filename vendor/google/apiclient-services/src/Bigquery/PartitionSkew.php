<?php


namespace Google\Service\Bigquery;

class PartitionSkew extends \Google\Collection
{
  protected $collection_key = 'skewSources';
  protected $skewSourcesType = SkewSource::class;
  protected $skewSourcesDataType = 'array';

  
  public function setSkewSources($skewSources)
  {
    $this->skewSources = $skewSources;
  }
  
  public function getSkewSources()
  {
    return $this->skewSources;
  }
}


class_alias(PartitionSkew::class, 'Google_Service_Bigquery_PartitionSkew');
