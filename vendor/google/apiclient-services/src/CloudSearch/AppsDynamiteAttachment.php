<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteAttachment extends \Google\Model
{
  protected $addOnDataType = GoogleChatV1ContextualAddOnMarkup::class;
  protected $addOnDataDataType = '';
  protected $appIdType = AppsDynamiteUserId::class;
  protected $appIdDataType = '';
  
  public $attachmentId;
  protected $cardAddOnDataType = AppsDynamiteSharedCard::class;
  protected $cardAddOnDataDataType = '';
  protected $deprecatedAddOnDataType = ContextualAddOnMarkup::class;
  protected $deprecatedAddOnDataDataType = '';
  protected $slackDataType = AppsDynamiteV1ApiCompatV1Attachment::class;
  protected $slackDataDataType = '';
  
  public $slackDataImageUrlHeight;

  
  public function setAddOnData(GoogleChatV1ContextualAddOnMarkup $addOnData)
  {
    $this->addOnData = $addOnData;
  }
  
  public function getAddOnData()
  {
    return $this->addOnData;
  }
  
  public function setAppId(AppsDynamiteUserId $appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setAttachmentId($attachmentId)
  {
    $this->attachmentId = $attachmentId;
  }
  
  public function getAttachmentId()
  {
    return $this->attachmentId;
  }
  
  public function setCardAddOnData(AppsDynamiteSharedCard $cardAddOnData)
  {
    $this->cardAddOnData = $cardAddOnData;
  }
  
  public function getCardAddOnData()
  {
    return $this->cardAddOnData;
  }
  
  public function setDeprecatedAddOnData(ContextualAddOnMarkup $deprecatedAddOnData)
  {
    $this->deprecatedAddOnData = $deprecatedAddOnData;
  }
  
  public function getDeprecatedAddOnData()
  {
    return $this->deprecatedAddOnData;
  }
  
  public function setSlackData(AppsDynamiteV1ApiCompatV1Attachment $slackData)
  {
    $this->slackData = $slackData;
  }
  
  public function getSlackData()
  {
    return $this->slackData;
  }
  
  public function setSlackDataImageUrlHeight($slackDataImageUrlHeight)
  {
    $this->slackDataImageUrlHeight = $slackDataImageUrlHeight;
  }
  
  public function getSlackDataImageUrlHeight()
  {
    return $this->slackDataImageUrlHeight;
  }
}


class_alias(AppsDynamiteAttachment::class, 'Google_Service_CloudSearch_AppsDynamiteAttachment');
