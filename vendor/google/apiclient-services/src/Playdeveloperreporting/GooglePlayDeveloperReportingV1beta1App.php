<?php


namespace Google\Service\Playdeveloperreporting;

class GooglePlayDeveloperReportingV1beta1App extends \Google\Model
{
  
  public $displayName;
  
  public $name;
  
  public $packageName;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
}


class_alias(GooglePlayDeveloperReportingV1beta1App::class, 'Google_Service_Playdeveloperreporting_GooglePlayDeveloperReportingV1beta1App');
