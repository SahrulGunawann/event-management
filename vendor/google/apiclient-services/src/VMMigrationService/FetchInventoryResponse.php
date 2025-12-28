<?php


namespace Google\Service\VMMigrationService;

class FetchInventoryResponse extends \Google\Model
{
  protected $awsVmsType = AwsVmsDetails::class;
  protected $awsVmsDataType = '';
  protected $azureVmsType = AzureVmsDetails::class;
  protected $azureVmsDataType = '';
  
  public $nextPageToken;
  
  public $updateTime;
  protected $vmwareVmsType = VmwareVmsDetails::class;
  protected $vmwareVmsDataType = '';

  
  public function setAwsVms(AwsVmsDetails $awsVms)
  {
    $this->awsVms = $awsVms;
  }
  
  public function getAwsVms()
  {
    return $this->awsVms;
  }
  
  public function setAzureVms(AzureVmsDetails $azureVms)
  {
    $this->azureVms = $azureVms;
  }
  
  public function getAzureVms()
  {
    return $this->azureVms;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVmwareVms(VmwareVmsDetails $vmwareVms)
  {
    $this->vmwareVms = $vmwareVms;
  }
  
  public function getVmwareVms()
  {
    return $this->vmwareVms;
  }
}


class_alias(FetchInventoryResponse::class, 'Google_Service_VMMigrationService_FetchInventoryResponse');
