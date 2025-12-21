<?php


namespace Google\Service\Connectors;

class ExecuteActionResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  
  public $metadata;
  
  public $results;

  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
}


class_alias(ExecuteActionResponse::class, 'Google_Service_Connectors_ExecuteActionResponse');
