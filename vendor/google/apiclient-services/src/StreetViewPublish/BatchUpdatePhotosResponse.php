<?php


namespace Google\Service\StreetViewPublish;

class BatchUpdatePhotosResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  protected $resultsType = PhotoResponse::class;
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


class_alias(BatchUpdatePhotosResponse::class, 'Google_Service_StreetViewPublish_BatchUpdatePhotosResponse');
