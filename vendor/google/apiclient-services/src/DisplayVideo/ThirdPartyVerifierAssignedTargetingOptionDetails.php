<?php


namespace Google\Service\DisplayVideo;

class ThirdPartyVerifierAssignedTargetingOptionDetails extends \Google\Model
{
  protected $adlooxType = Adloox::class;
  protected $adlooxDataType = '';
  protected $doubleVerifyType = DoubleVerify::class;
  protected $doubleVerifyDataType = '';
  protected $integralAdScienceType = IntegralAdScience::class;
  protected $integralAdScienceDataType = '';

  
  public function setAdloox(Adloox $adloox)
  {
    $this->adloox = $adloox;
  }
  
  public function getAdloox()
  {
    return $this->adloox;
  }
  
  public function setDoubleVerify(DoubleVerify $doubleVerify)
  {
    $this->doubleVerify = $doubleVerify;
  }
  
  public function getDoubleVerify()
  {
    return $this->doubleVerify;
  }
  
  public function setIntegralAdScience(IntegralAdScience $integralAdScience)
  {
    $this->integralAdScience = $integralAdScience;
  }
  
  public function getIntegralAdScience()
  {
    return $this->integralAdScience;
  }
}


class_alias(ThirdPartyVerifierAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_ThirdPartyVerifierAssignedTargetingOptionDetails');
