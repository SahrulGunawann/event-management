<?php


namespace Google\Service\Testing;

class AndroidDevice extends \Google\Model
{
  
  public $androidModelId;
  
  public $androidVersionId;
  
  public $locale;
  
  public $orientation;

  
  public function setAndroidModelId($androidModelId)
  {
    $this->androidModelId = $androidModelId;
  }
  
  public function getAndroidModelId()
  {
    return $this->androidModelId;
  }
  
  public function setAndroidVersionId($androidVersionId)
  {
    $this->androidVersionId = $androidVersionId;
  }
  
  public function getAndroidVersionId()
  {
    return $this->androidVersionId;
  }
  
  public function setLocale($locale)
  {
    $this->locale = $locale;
  }
  
  public function getLocale()
  {
    return $this->locale;
  }
  
  public function setOrientation($orientation)
  {
    $this->orientation = $orientation;
  }
  
  public function getOrientation()
  {
    return $this->orientation;
  }
}


class_alias(AndroidDevice::class, 'Google_Service_Testing_AndroidDevice');
