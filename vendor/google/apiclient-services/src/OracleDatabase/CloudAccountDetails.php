<?php


namespace Google\Service\OracleDatabase;

class CloudAccountDetails extends \Google\Model
{
  
  public $accountCreationUri;
  
  public $cloudAccount;
  
  public $cloudAccountHomeRegion;
  
  public $linkExistingAccountUri;

  
  public function setAccountCreationUri($accountCreationUri)
  {
    $this->accountCreationUri = $accountCreationUri;
  }
  
  public function getAccountCreationUri()
  {
    return $this->accountCreationUri;
  }
  
  public function setCloudAccount($cloudAccount)
  {
    $this->cloudAccount = $cloudAccount;
  }
  
  public function getCloudAccount()
  {
    return $this->cloudAccount;
  }
  
  public function setCloudAccountHomeRegion($cloudAccountHomeRegion)
  {
    $this->cloudAccountHomeRegion = $cloudAccountHomeRegion;
  }
  
  public function getCloudAccountHomeRegion()
  {
    return $this->cloudAccountHomeRegion;
  }
  
  public function setLinkExistingAccountUri($linkExistingAccountUri)
  {
    $this->linkExistingAccountUri = $linkExistingAccountUri;
  }
  
  public function getLinkExistingAccountUri()
  {
    return $this->linkExistingAccountUri;
  }
}


class_alias(CloudAccountDetails::class, 'Google_Service_OracleDatabase_CloudAccountDetails');
