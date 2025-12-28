<?php


namespace Google\Service\StreetViewPublish;

class BatchGetPhotosResponse extends \Google\Collection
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


class_alias(BatchGetPhotosResponse::class, 'Google_Service_StreetViewPublish_BatchGetPhotosResponse');
