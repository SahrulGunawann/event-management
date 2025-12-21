<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2SecurityBulletin extends \Google\Model
{
  
  public $bulletinId;
  
  public $submissionTime;
  
  public $suggestedUpgradeVersion;

  
  public function setBulletinId($bulletinId)
  {
    $this->bulletinId = $bulletinId;
  }
  
  public function getBulletinId()
  {
    return $this->bulletinId;
  }
  
  public function setSubmissionTime($submissionTime)
  {
    $this->submissionTime = $submissionTime;
  }
  
  public function getSubmissionTime()
  {
    return $this->submissionTime;
  }
  
  public function setSuggestedUpgradeVersion($suggestedUpgradeVersion)
  {
    $this->suggestedUpgradeVersion = $suggestedUpgradeVersion;
  }
  
  public function getSuggestedUpgradeVersion()
  {
    return $this->suggestedUpgradeVersion;
  }
}


class_alias(GoogleCloudSecuritycenterV2SecurityBulletin::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2SecurityBulletin');
