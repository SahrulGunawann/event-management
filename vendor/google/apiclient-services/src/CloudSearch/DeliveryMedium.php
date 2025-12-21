<?php


namespace Google\Service\CloudSearch;

class DeliveryMedium extends \Google\Model
{
  
  public $mediumType;
  protected $selfPhoneType = VoicePhoneNumber::class;
  protected $selfPhoneDataType = '';

  
  public function setMediumType($mediumType)
  {
    $this->mediumType = $mediumType;
  }
  
  public function getMediumType()
  {
    return $this->mediumType;
  }
  
  public function setSelfPhone(VoicePhoneNumber $selfPhone)
  {
    $this->selfPhone = $selfPhone;
  }
  
  public function getSelfPhone()
  {
    return $this->selfPhone;
  }
}


class_alias(DeliveryMedium::class, 'Google_Service_CloudSearch_DeliveryMedium');
