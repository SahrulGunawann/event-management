<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1SearchExampleComparisonsRequest extends \Google\Model
{
  
  public $pageSize;
  
  public $pageToken;

  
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


class_alias(GoogleCloudDatalabelingV1beta1SearchExampleComparisonsRequest::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1SearchExampleComparisonsRequest');
