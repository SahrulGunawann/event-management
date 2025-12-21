<?php


namespace Google\Service\ParameterManager;

class ListParametersResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $parametersType = Parameter::class;
  protected $parametersDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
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


class_alias(ListParametersResponse::class, 'Google_Service_ParameterManager_ListParametersResponse');
