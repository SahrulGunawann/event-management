<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListGlossariesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachableLocations';
  protected $glossariesType = GoogleCloudDataplexV1Glossary::class;
  protected $glossariesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachableLocations;

  
  public function setGlossaries($glossaries)
  {
    $this->glossaries = $glossaries;
  }
  
  public function getGlossaries()
  {
    return $this->glossaries;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachableLocations($unreachableLocations)
  {
    $this->unreachableLocations = $unreachableLocations;
  }
  
  public function getUnreachableLocations()
  {
    return $this->unreachableLocations;
  }
}


class_alias(GoogleCloudDataplexV1ListGlossariesResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListGlossariesResponse');
