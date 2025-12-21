<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ListRuntimeProjectAttachmentsResponse extends \Google\Collection
{
  protected $collection_key = 'runtimeProjectAttachments';
  
  public $nextPageToken;
  protected $runtimeProjectAttachmentsType = GoogleCloudApihubV1RuntimeProjectAttachment::class;
  protected $runtimeProjectAttachmentsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRuntimeProjectAttachments($runtimeProjectAttachments)
  {
    $this->runtimeProjectAttachments = $runtimeProjectAttachments;
  }
  
  public function getRuntimeProjectAttachments()
  {
    return $this->runtimeProjectAttachments;
  }
}


class_alias(GoogleCloudApihubV1ListRuntimeProjectAttachmentsResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1ListRuntimeProjectAttachmentsResponse');
