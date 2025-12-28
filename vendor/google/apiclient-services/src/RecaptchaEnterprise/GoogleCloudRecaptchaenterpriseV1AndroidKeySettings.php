<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1AndroidKeySettings extends \Google\Collection
{
  protected $collection_key = 'allowedPackageNames';
  
  public $allowAllPackageNames;
  
  public $allowedPackageNames;
  
  public $supportNonGoogleAppStoreDistribution;

  
  public function setAllowAllPackageNames($allowAllPackageNames)
  {
    $this->allowAllPackageNames = $allowAllPackageNames;
  }
  
  public function getAllowAllPackageNames()
  {
    return $this->allowAllPackageNames;
  }
  
  public function setAllowedPackageNames($allowedPackageNames)
  {
    $this->allowedPackageNames = $allowedPackageNames;
  }
  
  public function getAllowedPackageNames()
  {
    return $this->allowedPackageNames;
  }
  
  public function setSupportNonGoogleAppStoreDistribution($supportNonGoogleAppStoreDistribution)
  {
    $this->supportNonGoogleAppStoreDistribution = $supportNonGoogleAppStoreDistribution;
  }
  
  public function getSupportNonGoogleAppStoreDistribution()
  {
    return $this->supportNonGoogleAppStoreDistribution;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1AndroidKeySettings::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1AndroidKeySettings');
