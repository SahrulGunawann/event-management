<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1ReconcileTagsResponse extends \Google\Model
{
  
  public $createdTagsCount;
  
  public $deletedTagsCount;
  
  public $updatedTagsCount;

  
  public function setCreatedTagsCount($createdTagsCount)
  {
    $this->createdTagsCount = $createdTagsCount;
  }
  
  public function getCreatedTagsCount()
  {
    return $this->createdTagsCount;
  }
  
  public function setDeletedTagsCount($deletedTagsCount)
  {
    $this->deletedTagsCount = $deletedTagsCount;
  }
  
  public function getDeletedTagsCount()
  {
    return $this->deletedTagsCount;
  }
  
  public function setUpdatedTagsCount($updatedTagsCount)
  {
    $this->updatedTagsCount = $updatedTagsCount;
  }
  
  public function getUpdatedTagsCount()
  {
    return $this->updatedTagsCount;
  }
}


class_alias(GoogleCloudDatacatalogV1ReconcileTagsResponse::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1ReconcileTagsResponse');
