<?php


namespace Google\Service\YouTube;

class LiveChatSuperStickerDetails extends \Google\Model
{
  
  public $amountDisplayString;
  
  public $amountMicros;
  
  public $currency;
  protected $superStickerMetadataType = SuperStickerMetadata::class;
  protected $superStickerMetadataDataType = '';
  
  public $tier;

  
  public function setAmountDisplayString($amountDisplayString)
  {
    $this->amountDisplayString = $amountDisplayString;
  }
  
  public function getAmountDisplayString()
  {
    return $this->amountDisplayString;
  }
  
  public function setAmountMicros($amountMicros)
  {
    $this->amountMicros = $amountMicros;
  }
  
  public function getAmountMicros()
  {
    return $this->amountMicros;
  }
  
  public function setCurrency($currency)
  {
    $this->currency = $currency;
  }
  
  public function getCurrency()
  {
    return $this->currency;
  }
  
  public function setSuperStickerMetadata(SuperStickerMetadata $superStickerMetadata)
  {
    $this->superStickerMetadata = $superStickerMetadata;
  }
  
  public function getSuperStickerMetadata()
  {
    return $this->superStickerMetadata;
  }
  
  public function setTier($tier)
  {
    $this->tier = $tier;
  }
  
  public function getTier()
  {
    return $this->tier;
  }
}


class_alias(LiveChatSuperStickerDetails::class, 'Google_Service_YouTube_LiveChatSuperStickerDetails');
