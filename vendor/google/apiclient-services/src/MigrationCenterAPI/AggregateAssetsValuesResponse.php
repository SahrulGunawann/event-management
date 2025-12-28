<?php


namespace Google\Service\MigrationCenterAPI;

class AggregateAssetsValuesResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  protected $resultsType = AggregationResult::class;
  protected $resultsDataType = 'array';

  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
}


class_alias(AggregateAssetsValuesResponse::class, 'Google_Service_MigrationCenterAPI_AggregateAssetsValuesResponse');
