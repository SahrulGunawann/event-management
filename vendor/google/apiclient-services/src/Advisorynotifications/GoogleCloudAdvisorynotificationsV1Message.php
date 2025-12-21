<?php


namespace Google\Service\Advisorynotifications;

class GoogleCloudAdvisorynotificationsV1Message extends \Google\Collection
{
  protected $collection_key = 'attachments';
  protected $attachmentsType = GoogleCloudAdvisorynotificationsV1Attachment::class;
  protected $attachmentsDataType = 'array';
  protected $bodyType = GoogleCloudAdvisorynotificationsV1MessageBody::class;
  protected $bodyDataType = '';
  
  public $createTime;
  
  public $localizationTime;

  
  public function setAttachments($attachments)
  {
    $this->attachments = $attachments;
  }
  
  public function getAttachments()
  {
    return $this->attachments;
  }
  
  public function setBody(GoogleCloudAdvisorynotificationsV1MessageBody $body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setLocalizationTime($localizationTime)
  {
    $this->localizationTime = $localizationTime;
  }
  
  public function getLocalizationTime()
  {
    return $this->localizationTime;
  }
}


class_alias(GoogleCloudAdvisorynotificationsV1Message::class, 'Google_Service_Advisorynotifications_GoogleCloudAdvisorynotificationsV1Message');
