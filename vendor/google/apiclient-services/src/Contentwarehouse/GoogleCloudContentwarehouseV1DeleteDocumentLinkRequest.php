<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1DeleteDocumentLinkRequest extends \Google\Model
{
  protected $requestMetadataType = GoogleCloudContentwarehouseV1RequestMetadata::class;
  protected $requestMetadataDataType = '';

  
  public function setRequestMetadata(GoogleCloudContentwarehouseV1RequestMetadata $requestMetadata)
  {
    $this->requestMetadata = $requestMetadata;
  }
  
  public function getRequestMetadata()
  {
    return $this->requestMetadata;
  }
}


class_alias(GoogleCloudContentwarehouseV1DeleteDocumentLinkRequest::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1DeleteDocumentLinkRequest');
