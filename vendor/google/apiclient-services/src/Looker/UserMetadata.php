<?php


namespace Google\Service\Looker;

class UserMetadata extends \Google\Model
{
  
  public $additionalDeveloperUserCount;
  
  public $additionalStandardUserCount;
  
  public $additionalViewerUserCount;

  
  public function setAdditionalDeveloperUserCount($additionalDeveloperUserCount)
  {
    $this->additionalDeveloperUserCount = $additionalDeveloperUserCount;
  }
  
  public function getAdditionalDeveloperUserCount()
  {
    return $this->additionalDeveloperUserCount;
  }
  
  public function setAdditionalStandardUserCount($additionalStandardUserCount)
  {
    $this->additionalStandardUserCount = $additionalStandardUserCount;
  }
  
  public function getAdditionalStandardUserCount()
  {
    return $this->additionalStandardUserCount;
  }
  
  public function setAdditionalViewerUserCount($additionalViewerUserCount)
  {
    $this->additionalViewerUserCount = $additionalViewerUserCount;
  }
  
  public function getAdditionalViewerUserCount()
  {
    return $this->additionalViewerUserCount;
  }
}


class_alias(UserMetadata::class, 'Google_Service_Looker_UserMetadata');
