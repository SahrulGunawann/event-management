<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1TransactionDataGatewayInfo extends \Google\Model
{
  
  public $avsResponseCode;
  
  public $cvvResponseCode;
  
  public $gatewayResponseCode;
  
  public $name;

  
  public function setAvsResponseCode($avsResponseCode)
  {
    $this->avsResponseCode = $avsResponseCode;
  }
  
  public function getAvsResponseCode()
  {
    return $this->avsResponseCode;
  }
  
  public function setCvvResponseCode($cvvResponseCode)
  {
    $this->cvvResponseCode = $cvvResponseCode;
  }
  
  public function getCvvResponseCode()
  {
    return $this->cvvResponseCode;
  }
  
  public function setGatewayResponseCode($gatewayResponseCode)
  {
    $this->gatewayResponseCode = $gatewayResponseCode;
  }
  
  public function getGatewayResponseCode()
  {
    return $this->gatewayResponseCode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1TransactionDataGatewayInfo::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1TransactionDataGatewayInfo');
