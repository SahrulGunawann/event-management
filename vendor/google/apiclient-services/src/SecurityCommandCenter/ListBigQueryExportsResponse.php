<?php


namespace Google\Service\SecurityCommandCenter;

class ListBigQueryExportsResponse extends \Google\Collection
{
  protected $collection_key = 'bigQueryExports';
  protected $bigQueryExportsType = GoogleCloudSecuritycenterV1BigQueryExport::class;
  protected $bigQueryExportsDataType = 'array';
  
  public $nextPageToken;

  
  public function setBigQueryExports($bigQueryExports)
  {
    $this->bigQueryExports = $bigQueryExports;
  }
  
  public function getBigQueryExports()
  {
    return $this->bigQueryExports;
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


class_alias(ListBigQueryExportsResponse::class, 'Google_Service_SecurityCommandCenter_ListBigQueryExportsResponse');
