<?php


namespace Google\Service\Backupdr;

class ListDataSourceReferencesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $dataSourceReferencesType = DataSourceReference::class;
  protected $dataSourceReferencesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setDataSourceReferences($dataSourceReferences)
  {
    $this->dataSourceReferences = $dataSourceReferences;
  }
  
  public function getDataSourceReferences()
  {
    return $this->dataSourceReferences;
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


class_alias(ListDataSourceReferencesResponse::class, 'Google_Service_Backupdr_ListDataSourceReferencesResponse');
