<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1ResponseMetadata extends \Google\Model
{
  
  public $requestId;

  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(GoogleCloudContentwarehouseV1ResponseMetadata::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1ResponseMetadata');
