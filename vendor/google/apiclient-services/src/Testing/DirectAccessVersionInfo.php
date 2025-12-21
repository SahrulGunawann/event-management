<?php


namespace Google\Service\Testing;

class DirectAccessVersionInfo extends \Google\Model
{
  
  public $directAccessSupported;
  
  public $minimumAndroidStudioVersion;

  
  public function setDirectAccessSupported($directAccessSupported)
  {
    $this->directAccessSupported = $directAccessSupported;
  }
  
  public function getDirectAccessSupported()
  {
    return $this->directAccessSupported;
  }
  
  public function setMinimumAndroidStudioVersion($minimumAndroidStudioVersion)
  {
    $this->minimumAndroidStudioVersion = $minimumAndroidStudioVersion;
  }
  
  public function getMinimumAndroidStudioVersion()
  {
    return $this->minimumAndroidStudioVersion;
  }
}


class_alias(DirectAccessVersionInfo::class, 'Google_Service_Testing_DirectAccessVersionInfo');
