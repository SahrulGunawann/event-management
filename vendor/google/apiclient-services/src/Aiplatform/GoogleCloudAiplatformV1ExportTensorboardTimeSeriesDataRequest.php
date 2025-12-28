<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExportTensorboardTimeSeriesDataRequest extends \Google\Model
{
  
  public $filter;
  
  public $orderBy;
  
  public $pageSize;
  
  public $pageToken;

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setOrderBy($orderBy)
  {
    $this->orderBy = $orderBy;
  }
  
  public function getOrderBy()
  {
    return $this->orderBy;
  }
  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
}


class_alias(GoogleCloudAiplatformV1ExportTensorboardTimeSeriesDataRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExportTensorboardTimeSeriesDataRequest');
