<?php


namespace Google\Service\Contentwarehouse;

class CloudAiPlatformTenantresourceInfraSpannerConfigCreateDatabaseOptions extends \Google\Model
{
  
  public $cmekCloudResourceName;
  
  public $cmekCloudResourceType;
  
  public $cmekServiceName;

  
  public function setCmekCloudResourceName($cmekCloudResourceName)
  {
    $this->cmekCloudResourceName = $cmekCloudResourceName;
  }
  
  public function getCmekCloudResourceName()
  {
    return $this->cmekCloudResourceName;
  }
  
  public function setCmekCloudResourceType($cmekCloudResourceType)
  {
    $this->cmekCloudResourceType = $cmekCloudResourceType;
  }
  
  public function getCmekCloudResourceType()
  {
    return $this->cmekCloudResourceType;
  }
  
  public function setCmekServiceName($cmekServiceName)
  {
    $this->cmekServiceName = $cmekServiceName;
  }
  
  public function getCmekServiceName()
  {
    return $this->cmekServiceName;
  }
}


class_alias(CloudAiPlatformTenantresourceInfraSpannerConfigCreateDatabaseOptions::class, 'Google_Service_Contentwarehouse_CloudAiPlatformTenantresourceInfraSpannerConfigCreateDatabaseOptions');
