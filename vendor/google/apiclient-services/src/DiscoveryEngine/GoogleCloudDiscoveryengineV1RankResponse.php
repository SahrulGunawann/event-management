<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1RankResponse extends \Google\Collection
{
  protected $collection_key = 'records';
  protected $recordsType = GoogleCloudDiscoveryengineV1RankingRecord::class;
  protected $recordsDataType = 'array';

  
  public function setRecords($records)
  {
    $this->records = $records;
  }
  
  public function getRecords()
  {
    return $this->records;
  }
}


class_alias(GoogleCloudDiscoveryengineV1RankResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1RankResponse');
