<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1IOSKeySettings extends \Google\Collection
{
  protected $collection_key = 'allowedBundleIds';
  
  public $allowAllBundleIds;
  
  public $allowedBundleIds;
  protected $appleDeveloperIdType = GoogleCloudRecaptchaenterpriseV1AppleDeveloperId::class;
  protected $appleDeveloperIdDataType = '';

  
  public function setAllowAllBundleIds($allowAllBundleIds)
  {
    $this->allowAllBundleIds = $allowAllBundleIds;
  }
  
  public function getAllowAllBundleIds()
  {
    return $this->allowAllBundleIds;
  }
  
  public function setAllowedBundleIds($allowedBundleIds)
  {
    $this->allowedBundleIds = $allowedBundleIds;
  }
  
  public function getAllowedBundleIds()
  {
    return $this->allowedBundleIds;
  }
  
  public function setAppleDeveloperId(GoogleCloudRecaptchaenterpriseV1AppleDeveloperId $appleDeveloperId)
  {
    $this->appleDeveloperId = $appleDeveloperId;
  }
  
  public function getAppleDeveloperId()
  {
    return $this->appleDeveloperId;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1IOSKeySettings::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1IOSKeySettings');
