<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaRankResponse extends \Google\Collection
{
  protected $collection_key = 'records';
  protected $recordsType = GoogleCloudDiscoveryengineV1betaRankingRecord::class;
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


class_alias(GoogleCloudDiscoveryengineV1betaRankResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaRankResponse');
