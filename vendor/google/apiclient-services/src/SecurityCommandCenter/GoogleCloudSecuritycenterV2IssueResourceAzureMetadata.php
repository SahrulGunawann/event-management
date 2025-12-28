<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2IssueResourceAzureMetadata extends \Google\Model
{
  protected $subscriptionType = GoogleCloudSecuritycenterV2IssueResourceAzureMetadataAzureSubscription::class;
  protected $subscriptionDataType = '';

  
  public function setSubscription(GoogleCloudSecuritycenterV2IssueResourceAzureMetadataAzureSubscription $subscription)
  {
    $this->subscription = $subscription;
  }
  
  public function getSubscription()
  {
    return $this->subscription;
  }
}


class_alias(GoogleCloudSecuritycenterV2IssueResourceAzureMetadata::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2IssueResourceAzureMetadata');
