<?php


namespace Google\Service\CloudSearch;

class DebugResponse extends \Google\Model
{
  
  public $gsrRequest;
  
  public $gsrResponse;
  protected $searchResponseType = SearchResponse::class;
  protected $searchResponseDataType = '';

  
  public function setGsrRequest($gsrRequest)
  {
    $this->gsrRequest = $gsrRequest;
  }
  
  public function getGsrRequest()
  {
    return $this->gsrRequest;
  }
  
  public function setGsrResponse($gsrResponse)
  {
    $this->gsrResponse = $gsrResponse;
  }
  
  public function getGsrResponse()
  {
    return $this->gsrResponse;
  }
  
  public function setSearchResponse(SearchResponse $searchResponse)
  {
    $this->searchResponse = $searchResponse;
  }
  
  public function getSearchResponse()
  {
    return $this->searchResponse;
  }
}


class_alias(DebugResponse::class, 'Google_Service_CloudSearch_DebugResponse');
