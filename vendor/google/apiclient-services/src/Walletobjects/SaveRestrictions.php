<?php


namespace Google\Service\Walletobjects;

class SaveRestrictions extends \Google\Model
{
  
  public $restrictToEmailSha256;

  
  public function setRestrictToEmailSha256($restrictToEmailSha256)
  {
    $this->restrictToEmailSha256 = $restrictToEmailSha256;
  }
  
  public function getRestrictToEmailSha256()
  {
    return $this->restrictToEmailSha256;
  }
}


class_alias(SaveRestrictions::class, 'Google_Service_Walletobjects_SaveRestrictions');
