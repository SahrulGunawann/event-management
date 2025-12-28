<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1ListIpOverridesResponse extends \Google\Collection
{
  protected $collection_key = 'ipOverrides';
  protected $ipOverridesType = GoogleCloudRecaptchaenterpriseV1IpOverrideData::class;
  protected $ipOverridesDataType = 'array';
  
  public $nextPageToken;

  
  public function setIpOverrides($ipOverrides)
  {
    $this->ipOverrides = $ipOverrides;
  }
  
  public function getIpOverrides()
  {
    return $this->ipOverrides;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1ListIpOverridesResponse::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1ListIpOverridesResponse');
