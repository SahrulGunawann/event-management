<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1AddIpOverrideRequest extends \Google\Model
{
  protected $ipOverrideDataType = GoogleCloudRecaptchaenterpriseV1IpOverrideData::class;
  protected $ipOverrideDataDataType = '';

  
  public function setIpOverrideData(GoogleCloudRecaptchaenterpriseV1IpOverrideData $ipOverrideData)
  {
    $this->ipOverrideData = $ipOverrideData;
  }
  
  public function getIpOverrideData()
  {
    return $this->ipOverrideData;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1AddIpOverrideRequest::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1AddIpOverrideRequest');
