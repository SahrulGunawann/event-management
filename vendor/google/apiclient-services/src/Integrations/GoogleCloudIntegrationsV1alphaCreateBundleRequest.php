<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaCreateBundleRequest extends \Google\Collection
{
  protected $collection_key = 'integrations';
  
  public $bundleId;
  
  public $integrations;
  
  public $secondaryCustomerOrgId;

  
  public function setBundleId($bundleId)
  {
    $this->bundleId = $bundleId;
  }
  
  public function getBundleId()
  {
    return $this->bundleId;
  }
  
  public function setIntegrations($integrations)
  {
    $this->integrations = $integrations;
  }
  
  public function getIntegrations()
  {
    return $this->integrations;
  }
  
  public function setSecondaryCustomerOrgId($secondaryCustomerOrgId)
  {
    $this->secondaryCustomerOrgId = $secondaryCustomerOrgId;
  }
  
  public function getSecondaryCustomerOrgId()
  {
    return $this->secondaryCustomerOrgId;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaCreateBundleRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaCreateBundleRequest');
