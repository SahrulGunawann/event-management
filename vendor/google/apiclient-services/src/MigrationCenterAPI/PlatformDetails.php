<?php


namespace Google\Service\MigrationCenterAPI;

class PlatformDetails extends \Google\Model
{
  protected $awsEc2DetailsType = AwsEc2PlatformDetails::class;
  protected $awsEc2DetailsDataType = '';
  protected $azureVmDetailsType = AzureVmPlatformDetails::class;
  protected $azureVmDetailsDataType = '';
  protected $genericDetailsType = GenericPlatformDetails::class;
  protected $genericDetailsDataType = '';
  protected $physicalDetailsType = PhysicalPlatformDetails::class;
  protected $physicalDetailsDataType = '';
  protected $vmwareDetailsType = VmwarePlatformDetails::class;
  protected $vmwareDetailsDataType = '';

  
  public function setAwsEc2Details(AwsEc2PlatformDetails $awsEc2Details)
  {
    $this->awsEc2Details = $awsEc2Details;
  }
  
  public function getAwsEc2Details()
  {
    return $this->awsEc2Details;
  }
  
  public function setAzureVmDetails(AzureVmPlatformDetails $azureVmDetails)
  {
    $this->azureVmDetails = $azureVmDetails;
  }
  
  public function getAzureVmDetails()
  {
    return $this->azureVmDetails;
  }
  
  public function setGenericDetails(GenericPlatformDetails $genericDetails)
  {
    $this->genericDetails = $genericDetails;
  }
  
  public function getGenericDetails()
  {
    return $this->genericDetails;
  }
  
  public function setPhysicalDetails(PhysicalPlatformDetails $physicalDetails)
  {
    $this->physicalDetails = $physicalDetails;
  }
  
  public function getPhysicalDetails()
  {
    return $this->physicalDetails;
  }
  
  public function setVmwareDetails(VmwarePlatformDetails $vmwareDetails)
  {
    $this->vmwareDetails = $vmwareDetails;
  }
  
  public function getVmwareDetails()
  {
    return $this->vmwareDetails;
  }
}


class_alias(PlatformDetails::class, 'Google_Service_MigrationCenterAPI_PlatformDetails');
