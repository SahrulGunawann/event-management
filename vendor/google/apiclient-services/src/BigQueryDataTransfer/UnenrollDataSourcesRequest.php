<?php


namespace Google\Service\BigQueryDataTransfer;

class UnenrollDataSourcesRequest extends \Google\Collection
{
  protected $collection_key = 'dataSourceIds';
  
  public $dataSourceIds;

  
  public function setDataSourceIds($dataSourceIds)
  {
    $this->dataSourceIds = $dataSourceIds;
  }
  
  public function getDataSourceIds()
  {
    return $this->dataSourceIds;
  }
}


class_alias(UnenrollDataSourcesRequest::class, 'Google_Service_BigQueryDataTransfer_UnenrollDataSourcesRequest');
