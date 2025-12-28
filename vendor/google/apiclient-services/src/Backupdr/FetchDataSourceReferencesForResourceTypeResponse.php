<?php


namespace Google\Service\Backupdr;

class FetchDataSourceReferencesForResourceTypeResponse extends \Google\Collection
{
  protected $collection_key = 'dataSourceReferences';
  protected $dataSourceReferencesType = DataSourceReference::class;
  protected $dataSourceReferencesDataType = 'array';
  
  public $nextPageToken;

  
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
}


class_alias(FetchDataSourceReferencesForResourceTypeResponse::class, 'Google_Service_Backupdr_FetchDataSourceReferencesForResourceTypeResponse');
