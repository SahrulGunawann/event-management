<?php


namespace Google\Service\Playdeveloperreporting;

class GooglePlayDeveloperReportingV1beta1DeviceId extends \Google\Model
{
  
  public $buildBrand;
  
  public $buildDevice;

  
  public function setBuildBrand($buildBrand)
  {
    $this->buildBrand = $buildBrand;
  }
  
  public function getBuildBrand()
  {
    return $this->buildBrand;
  }
  
  public function setBuildDevice($buildDevice)
  {
    $this->buildDevice = $buildDevice;
  }
  
  public function getBuildDevice()
  {
    return $this->buildDevice;
  }
}


class_alias(GooglePlayDeveloperReportingV1beta1DeviceId::class, 'Google_Service_Playdeveloperreporting_GooglePlayDeveloperReportingV1beta1DeviceId');
