<?php


namespace Google\Service\Adsense;

class AdBlockingRecoveryTag extends \Google\Model
{
  
  public $errorProtectionCode;
  
  public $tag;

  
  public function setErrorProtectionCode($errorProtectionCode)
  {
    $this->errorProtectionCode = $errorProtectionCode;
  }
  
  public function getErrorProtectionCode()
  {
    return $this->errorProtectionCode;
  }
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(AdBlockingRecoveryTag::class, 'Google_Service_Adsense_AdBlockingRecoveryTag');
