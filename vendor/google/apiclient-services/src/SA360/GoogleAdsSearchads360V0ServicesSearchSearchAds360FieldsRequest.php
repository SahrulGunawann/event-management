<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ServicesSearchSearchAds360FieldsRequest extends \Google\Model
{
  
  public $pageSize;
  
  public $pageToken;
  
  public $query;

  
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
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
}


class_alias(GoogleAdsSearchads360V0ServicesSearchSearchAds360FieldsRequest::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ServicesSearchSearchAds360FieldsRequest');
