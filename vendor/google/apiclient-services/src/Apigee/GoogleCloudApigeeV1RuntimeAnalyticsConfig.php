<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1RuntimeAnalyticsConfig extends \Google\Model
{
  
  public $billingPipelineEnabled;
  
  public $enabled;

  
  public function setBillingPipelineEnabled($billingPipelineEnabled)
  {
    $this->billingPipelineEnabled = $billingPipelineEnabled;
  }
  
  public function getBillingPipelineEnabled()
  {
    return $this->billingPipelineEnabled;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(GoogleCloudApigeeV1RuntimeAnalyticsConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1RuntimeAnalyticsConfig');
