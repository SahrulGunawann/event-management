<?php


namespace Google\Service\ParameterManager;

class ListParameterVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $parameterVersionsType = ParameterVersion::class;
  protected $parameterVersionsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setParameterVersions($parameterVersions)
  {
    $this->parameterVersions = $parameterVersions;
  }
  
  public function getParameterVersions()
  {
    return $this->parameterVersions;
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


class_alias(ListParameterVersionsResponse::class, 'Google_Service_ParameterManager_ListParameterVersionsResponse');
