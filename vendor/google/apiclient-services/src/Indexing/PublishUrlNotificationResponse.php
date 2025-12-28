<?php


namespace Google\Service\Indexing;

class PublishUrlNotificationResponse extends \Google\Model
{
  protected $urlNotificationMetadataType = UrlNotificationMetadata::class;
  protected $urlNotificationMetadataDataType = '';

  
  public function setUrlNotificationMetadata(UrlNotificationMetadata $urlNotificationMetadata)
  {
    $this->urlNotificationMetadata = $urlNotificationMetadata;
  }
  
  public function getUrlNotificationMetadata()
  {
    return $this->urlNotificationMetadata;
  }
}


class_alias(PublishUrlNotificationResponse::class, 'Google_Service_Indexing_PublishUrlNotificationResponse');
