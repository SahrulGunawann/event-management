<?php


namespace Google\Service\CloudFunctions;

class ListFunctionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $functionsType = CloudfunctionsFunction::class;
  protected $functionsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setFunctions($functions)
  {
    $this->functions = $functions;
  }
  
  public function getFunctions()
  {
    return $this->functions;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListFunctionsResponse::class, 'Google_Service_CloudFunctions_ListFunctionsResponse');
