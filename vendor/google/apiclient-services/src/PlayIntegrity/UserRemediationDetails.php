<?php


namespace Google\Service\PlayIntegrity;

class UserRemediationDetails extends \Google\Model
{
  
  public $remediation;

  
  public function setRemediation($remediation)
  {
    $this->remediation = $remediation;
  }
  
  public function getRemediation()
  {
    return $this->remediation;
  }
}


class_alias(UserRemediationDetails::class, 'Google_Service_PlayIntegrity_UserRemediationDetails');
