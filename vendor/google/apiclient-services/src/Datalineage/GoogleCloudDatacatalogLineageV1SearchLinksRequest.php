<?php


namespace Google\Service\Datalineage;

class GoogleCloudDatacatalogLineageV1SearchLinksRequest extends \Google\Model
{
  
  public $pageSize;
  
  public $pageToken;
  protected $sourceType = GoogleCloudDatacatalogLineageV1EntityReference::class;
  protected $sourceDataType = '';
  protected $targetType = GoogleCloudDatacatalogLineageV1EntityReference::class;
  protected $targetDataType = '';

  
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
  
  public function setSource(GoogleCloudDatacatalogLineageV1EntityReference $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setTarget(GoogleCloudDatacatalogLineageV1EntityReference $target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
}


class_alias(GoogleCloudDatacatalogLineageV1SearchLinksRequest::class, 'Google_Service_Datalineage_GoogleCloudDatacatalogLineageV1SearchLinksRequest');
