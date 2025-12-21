<?php


namespace Google\Service\Playdeveloperreporting;

class GooglePlayDeveloperReportingV1beta1Release extends \Google\Collection
{
  protected $collection_key = 'versionCodes';
  
  public $displayName;
  
  public $versionCodes;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setVersionCodes($versionCodes)
  {
    $this->versionCodes = $versionCodes;
  }
  
  public function getVersionCodes()
  {
    return $this->versionCodes;
  }
}


class_alias(GooglePlayDeveloperReportingV1beta1Release::class, 'Google_Service_Playdeveloperreporting_GooglePlayDeveloperReportingV1beta1Release');
