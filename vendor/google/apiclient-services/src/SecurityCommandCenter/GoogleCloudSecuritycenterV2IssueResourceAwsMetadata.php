<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2IssueResourceAwsMetadata extends \Google\Model
{
  protected $accountType = GoogleCloudSecuritycenterV2IssueResourceAwsMetadataAwsAccount::class;
  protected $accountDataType = '';

  
  public function setAccount(GoogleCloudSecuritycenterV2IssueResourceAwsMetadataAwsAccount $account)
  {
    $this->account = $account;
  }
  
  public function getAccount()
  {
    return $this->account;
  }
}


class_alias(GoogleCloudSecuritycenterV2IssueResourceAwsMetadata::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2IssueResourceAwsMetadata');
