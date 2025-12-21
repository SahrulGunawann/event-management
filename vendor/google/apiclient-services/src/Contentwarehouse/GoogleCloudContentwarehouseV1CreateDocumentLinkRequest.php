<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1CreateDocumentLinkRequest extends \Google\Model
{
  protected $documentLinkType = GoogleCloudContentwarehouseV1DocumentLink::class;
  protected $documentLinkDataType = '';
  protected $requestMetadataType = GoogleCloudContentwarehouseV1RequestMetadata::class;
  protected $requestMetadataDataType = '';

  
  public function setDocumentLink(GoogleCloudContentwarehouseV1DocumentLink $documentLink)
  {
    $this->documentLink = $documentLink;
  }
  
  public function getDocumentLink()
  {
    return $this->documentLink;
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


class_alias(GoogleCloudContentwarehouseV1CreateDocumentLinkRequest::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1CreateDocumentLinkRequest');
