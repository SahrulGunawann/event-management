<?php


namespace Google\Service\DatabaseMigrationService;

class ListConversionWorkspacesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $conversionWorkspacesType = ConversionWorkspace::class;
  protected $conversionWorkspacesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setConversionWorkspaces($conversionWorkspaces)
  {
    $this->conversionWorkspaces = $conversionWorkspaces;
  }
  
  public function getConversionWorkspaces()
  {
    return $this->conversionWorkspaces;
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


class_alias(ListConversionWorkspacesResponse::class, 'Google_Service_DatabaseMigrationService_ListConversionWorkspacesResponse');
