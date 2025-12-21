<?php


namespace Google\Service\CloudDomains;

class RetrieveRegisterParametersResponse extends \Google\Model
{
  protected $registerParametersType = RegisterParameters::class;
  protected $registerParametersDataType = '';

  
  public function setRegisterParameters(RegisterParameters $registerParameters)
  {
    $this->registerParameters = $registerParameters;
  }
  
  public function getRegisterParameters()
  {
    return $this->registerParameters;
  }
}


class_alias(RetrieveRegisterParametersResponse::class, 'Google_Service_CloudDomains_RetrieveRegisterParametersResponse');
