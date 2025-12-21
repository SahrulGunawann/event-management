<?php


namespace Google\Service\AndroidPublisher;

class SignupPromotion extends \Google\Model
{
  protected $oneTimeCodeType = OneTimeCode::class;
  protected $oneTimeCodeDataType = '';
  protected $vanityCodeType = VanityCode::class;
  protected $vanityCodeDataType = '';

  
  public function setOneTimeCode(OneTimeCode $oneTimeCode)
  {
    $this->oneTimeCode = $oneTimeCode;
  }
  
  public function getOneTimeCode()
  {
    return $this->oneTimeCode;
  }
  
  public function setVanityCode(VanityCode $vanityCode)
  {
    $this->vanityCode = $vanityCode;
  }
  
  public function getVanityCode()
  {
    return $this->vanityCode;
  }
}


class_alias(SignupPromotion::class, 'Google_Service_AndroidPublisher_SignupPromotion');
