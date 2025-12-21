<?php


namespace Google\Service\CloudSearch;

class Attachment extends \Google\Model
{
  protected $addOnDataType = GoogleChatV1ContextualAddOnMarkup::class;
  protected $addOnDataDataType = '';
  protected $appIdType = UserId::class;
  protected $appIdDataType = '';
  
  public $attachmentId;
  protected $cardAddOnDataType = AppsDynamiteStorageCard::class;
  protected $cardAddOnDataDataType = '';
  protected $componentSearchInfoType = AppsDynamiteSharedMessageComponentSearchInfo::class;
  protected $componentSearchInfoDataType = '';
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
  
  public function setAppId(UserId $appId)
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
  
  public function setCardAddOnData(AppsDynamiteStorageCard $cardAddOnData)
  {
    $this->cardAddOnData = $cardAddOnData;
  }
  
  public function getCardAddOnData()
  {
    return $this->cardAddOnData;
  }
  
  public function setComponentSearchInfo(AppsDynamiteSharedMessageComponentSearchInfo $componentSearchInfo)
  {
    $this->componentSearchInfo = $componentSearchInfo;
  }
  
  public function getComponentSearchInfo()
  {
    return $this->componentSearchInfo;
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


class_alias(Attachment::class, 'Google_Service_CloudSearch_Attachment');
