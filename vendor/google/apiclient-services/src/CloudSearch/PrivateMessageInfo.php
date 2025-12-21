<?php


namespace Google\Service\CloudSearch;

class PrivateMessageInfo extends \Google\Collection
{
  protected $collection_key = 'gsuiteIntegrationMetadata';
  protected $annotationsType = Annotation::class;
  protected $annotationsDataType = 'array';
  protected $attachmentsType = Attachment::class;
  protected $attachmentsDataType = 'array';
  protected $contextualAddOnMarkupType = GoogleChatV1ContextualAddOnMarkup::class;
  protected $contextualAddOnMarkupDataType = 'array';
  protected $gsuiteIntegrationMetadataType = GsuiteIntegrationMetadata::class;
  protected $gsuiteIntegrationMetadataDataType = 'array';
  
  public $text;
  protected $userIdType = UserId::class;
  protected $userIdDataType = '';

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setAttachments($attachments)
  {
    $this->attachments = $attachments;
  }
  
  public function getAttachments()
  {
    return $this->attachments;
  }
  
  public function setContextualAddOnMarkup($contextualAddOnMarkup)
  {
    $this->contextualAddOnMarkup = $contextualAddOnMarkup;
  }
  
  public function getContextualAddOnMarkup()
  {
    return $this->contextualAddOnMarkup;
  }
  
  public function setGsuiteIntegrationMetadata($gsuiteIntegrationMetadata)
  {
    $this->gsuiteIntegrationMetadata = $gsuiteIntegrationMetadata;
  }
  
  public function getGsuiteIntegrationMetadata()
  {
    return $this->gsuiteIntegrationMetadata;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setUserId(UserId $userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(PrivateMessageInfo::class, 'Google_Service_CloudSearch_PrivateMessageInfo');
