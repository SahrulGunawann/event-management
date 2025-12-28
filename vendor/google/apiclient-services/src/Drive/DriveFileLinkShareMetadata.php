<?php


namespace Google\Service\Drive;

class DriveFileLinkShareMetadata extends \Google\Model
{
  
  public $securityUpdateEligible;
  
  public $securityUpdateEnabled;

  
  public function setSecurityUpdateEligible($securityUpdateEligible)
  {
    $this->securityUpdateEligible = $securityUpdateEligible;
  }
  
  public function getSecurityUpdateEligible()
  {
    return $this->securityUpdateEligible;
  }
  
  public function setSecurityUpdateEnabled($securityUpdateEnabled)
  {
    $this->securityUpdateEnabled = $securityUpdateEnabled;
  }
  
  public function getSecurityUpdateEnabled()
  {
    return $this->securityUpdateEnabled;
  }
}


class_alias(DriveFileLinkShareMetadata::class, 'Google_Service_Drive_DriveFileLinkShareMetadata');
