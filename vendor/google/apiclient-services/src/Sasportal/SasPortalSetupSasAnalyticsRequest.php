<?php


namespace Google\Service\Sasportal;

class SasPortalSetupSasAnalyticsRequest extends \Google\Model
{
  
  public $userId;

  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(SasPortalSetupSasAnalyticsRequest::class, 'Google_Service_Sasportal_SasPortalSetupSasAnalyticsRequest');
