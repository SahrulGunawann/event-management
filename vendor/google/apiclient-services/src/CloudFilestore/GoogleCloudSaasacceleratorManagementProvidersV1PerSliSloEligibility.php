<?php


namespace Google\Service\CloudFilestore;

class GoogleCloudSaasacceleratorManagementProvidersV1PerSliSloEligibility extends \Google\Model
{
  protected $eligibilitiesType = GoogleCloudSaasacceleratorManagementProvidersV1SloEligibility::class;
  protected $eligibilitiesDataType = 'map';

  
  public function setEligibilities($eligibilities)
  {
    $this->eligibilities = $eligibilities;
  }
  
  public function getEligibilities()
  {
    return $this->eligibilities;
  }
}


class_alias(GoogleCloudSaasacceleratorManagementProvidersV1PerSliSloEligibility::class, 'Google_Service_CloudFilestore_GoogleCloudSaasacceleratorManagementProvidersV1PerSliSloEligibility');
