<?php


namespace Google\Service\HangoutsChat;

class CustomEmoji extends \Google\Model
{
  
  public $emojiName;
  
  public $name;
  protected $payloadType = CustomEmojiPayload::class;
  protected $payloadDataType = '';
  
  public $temporaryImageUri;
  
  public $uid;

  
  public function setEmojiName($emojiName)
  {
    $this->emojiName = $emojiName;
  }
  
  public function getEmojiName()
  {
    return $this->emojiName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPayload(CustomEmojiPayload $payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
  
  public function setTemporaryImageUri($temporaryImageUri)
  {
    $this->temporaryImageUri = $temporaryImageUri;
  }
  
  public function getTemporaryImageUri()
  {
    return $this->temporaryImageUri;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(CustomEmoji::class, 'Google_Service_HangoutsChat_CustomEmoji');
