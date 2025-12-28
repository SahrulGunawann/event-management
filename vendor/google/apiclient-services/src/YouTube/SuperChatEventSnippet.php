<?php


namespace Google\Service\YouTube;

class SuperChatEventSnippet extends \Google\Model
{
  
  public $amountMicros;
  
  public $channelId;
  
  public $commentText;
  
  public $createdAt;
  
  public $currency;
  
  public $displayString;
  
  public $isSuperStickerEvent;
  
  public $messageType;
  protected $superStickerMetadataType = SuperStickerMetadata::class;
  protected $superStickerMetadataDataType = '';
  protected $supporterDetailsType = ChannelProfileDetails::class;
  protected $supporterDetailsDataType = '';

  
  public function setAmountMicros($amountMicros)
  {
    $this->amountMicros = $amountMicros;
  }
  
  public function getAmountMicros()
  {
    return $this->amountMicros;
  }
  
  public function setChannelId($channelId)
  {
    $this->channelId = $channelId;
  }
  
  public function getChannelId()
  {
    return $this->channelId;
  }
  
  public function setCommentText($commentText)
  {
    $this->commentText = $commentText;
  }
  
  public function getCommentText()
  {
    return $this->commentText;
  }
  
  public function setCreatedAt($createdAt)
  {
    $this->createdAt = $createdAt;
  }
  
  public function getCreatedAt()
  {
    return $this->createdAt;
  }
  
  public function setCurrency($currency)
  {
    $this->currency = $currency;
  }
  
  public function getCurrency()
  {
    return $this->currency;
  }
  
  public function setDisplayString($displayString)
  {
    $this->displayString = $displayString;
  }
  
  public function getDisplayString()
  {
    return $this->displayString;
  }
  
  public function setIsSuperStickerEvent($isSuperStickerEvent)
  {
    $this->isSuperStickerEvent = $isSuperStickerEvent;
  }
  
  public function getIsSuperStickerEvent()
  {
    return $this->isSuperStickerEvent;
  }
  
  public function setMessageType($messageType)
  {
    $this->messageType = $messageType;
  }
  
  public function getMessageType()
  {
    return $this->messageType;
  }
  
  public function setSuperStickerMetadata(SuperStickerMetadata $superStickerMetadata)
  {
    $this->superStickerMetadata = $superStickerMetadata;
  }
  
  public function getSuperStickerMetadata()
  {
    return $this->superStickerMetadata;
  }
  
  public function setSupporterDetails(ChannelProfileDetails $supporterDetails)
  {
    $this->supporterDetails = $supporterDetails;
  }
  
  public function getSupporterDetails()
  {
    return $this->supporterDetails;
  }
}


class_alias(SuperChatEventSnippet::class, 'Google_Service_YouTube_SuperChatEventSnippet');
