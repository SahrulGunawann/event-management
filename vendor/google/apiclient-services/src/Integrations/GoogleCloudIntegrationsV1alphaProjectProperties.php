<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaProjectProperties extends \Google\Collection
{
  public const BILLING_TYPE_BILLING_TYPE_UNSPECIFIED = 'BILLING_TYPE_UNSPECIFIED';
  
  public const BILLING_TYPE_APIGEE_TRIALS = 'APIGEE_TRIALS';
  
  public const BILLING_TYPE_APIGEE_SUBSCRIPTION = 'APIGEE_SUBSCRIPTION';
  
  public const BILLING_TYPE_PAYG = 'PAYG';
  
  public const BILLING_TYPE_SUBSCRIPTION = 'SUBSCRIPTION';
  
  public const BILLING_TYPE_NO_BILLING = 'NO_BILLING';
  
  public const IP_ENABLEMENT_STATE_IP_ENABLEMENT_STATE_UNSPECIFIED = 'IP_ENABLEMENT_STATE_UNSPECIFIED';
  
  public const IP_ENABLEMENT_STATE_IP_ENABLEMENT_STATE_STANDALONE = 'IP_ENABLEMENT_STATE_STANDALONE';
  
  public const IP_ENABLEMENT_STATE_IP_ENABLEMENT_STATE_APIGEE = 'IP_ENABLEMENT_STATE_APIGEE';
  
  public const IP_ENABLEMENT_STATE_IP_ENABLEMENT_STATE_APIGEE_ENTITLED = 'IP_ENABLEMENT_STATE_APIGEE_ENTITLED';
  protected $collection_key = 'provisionedRegions';
  
  public $billingType;
  
  public $ipEnablementState;
  
  public $provisionedRegions;

  
  public function setBillingType($billingType)
  {
    $this->billingType = $billingType;
  }
  
  public function getBillingType()
  {
    return $this->billingType;
  }
  
  public function setIpEnablementState($ipEnablementState)
  {
    $this->ipEnablementState = $ipEnablementState;
  }
  
  public function getIpEnablementState()
  {
    return $this->ipEnablementState;
  }
  
  public function setProvisionedRegions($provisionedRegions)
  {
    $this->provisionedRegions = $provisionedRegions;
  }
  
  public function getProvisionedRegions()
  {
    return $this->provisionedRegions;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaProjectProperties::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaProjectProperties');
