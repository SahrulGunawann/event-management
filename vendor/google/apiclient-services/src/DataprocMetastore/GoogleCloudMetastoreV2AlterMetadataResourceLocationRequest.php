<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV2AlterMetadataResourceLocationRequest extends \Google\Model
{
  
  public $locationUri;
  
  public $resourceName;

  
  public function setLocationUri($locationUri)
  {
    $this->locationUri = $locationUri;
  }
  
  public function getLocationUri()
  {
    return $this->locationUri;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
}


class_alias(GoogleCloudMetastoreV2AlterMetadataResourceLocationRequest::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV2AlterMetadataResourceLocationRequest');
