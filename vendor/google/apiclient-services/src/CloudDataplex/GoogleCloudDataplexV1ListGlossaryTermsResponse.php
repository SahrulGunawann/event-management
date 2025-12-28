<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListGlossaryTermsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachableLocations';
  
  public $nextPageToken;
  protected $termsType = GoogleCloudDataplexV1GlossaryTerm::class;
  protected $termsDataType = 'array';
  
  public $unreachableLocations;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTerms($terms)
  {
    $this->terms = $terms;
  }
  
  public function getTerms()
  {
    return $this->terms;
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


class_alias(GoogleCloudDataplexV1ListGlossaryTermsResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListGlossaryTermsResponse');
