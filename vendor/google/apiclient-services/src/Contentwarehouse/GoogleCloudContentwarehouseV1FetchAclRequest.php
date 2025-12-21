<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1FetchAclRequest extends \Google\Model
{
  
  public $projectOwner;
  protected $requestMetadataType = GoogleCloudContentwarehouseV1RequestMetadata::class;
  protected $requestMetadataDataType = '';

  
  public function setProjectOwner($projectOwner)
  {
    $this->projectOwner = $projectOwner;
  }
  
  public function getProjectOwner()
  {
    return $this->projectOwner;
  }
  
  public function setRequestMetadata(GoogleCloudContentwarehouseV1RequestMetadata $requestMetadata)
  {
    $this->requestMetadata = $requestMetadata;
  }
  
  public function getRequestMetadata()
  {
    return $this->requestMetadata;
  }
}


class_alias(GoogleCloudContentwarehouseV1FetchAclRequest::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1FetchAclRequest');
