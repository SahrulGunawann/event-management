<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListEndpointAttachmentsResponse extends \Google\Collection
{
  protected $collection_key = 'endpointAttachments';
  protected $endpointAttachmentsType = GoogleCloudApigeeV1EndpointAttachment::class;
  protected $endpointAttachmentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setEndpointAttachments($endpointAttachments)
  {
    $this->endpointAttachments = $endpointAttachments;
  }
  
  public function getEndpointAttachments()
  {
    return $this->endpointAttachments;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudApigeeV1ListEndpointAttachmentsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListEndpointAttachmentsResponse');
