<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1MapValue extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = GoogleCloudDatapipelinesV1MapValueEntry::class;
  protected $entriesDataType = 'array';

  
  public function setEntries($entries)
  {
    $this->entries = $entries;
  }
  
  public function getEntries()
  {
    return $this->entries;
  }
}


class_alias(GoogleCloudDatapipelinesV1MapValue::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1MapValue');
