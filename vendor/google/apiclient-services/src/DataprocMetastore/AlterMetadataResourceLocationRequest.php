<?php


namespace Google\Service\DataprocMetastore;

class AlterMetadataResourceLocationRequest extends \Google\Model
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


class_alias(AlterMetadataResourceLocationRequest::class, 'Google_Service_DataprocMetastore_AlterMetadataResourceLocationRequest');
