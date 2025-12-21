<?php


namespace Google\Service\AlertCenter;

class AccountSuspensionWarning extends \Google\Collection
{
  
  public const STATE_ACCOUNT_SUSPENSION_WARNING_STATE_UNSPECIFIED = 'ACCOUNT_SUSPENSION_WARNING_STATE_UNSPECIFIED';
  
  public const STATE_WARNING = 'WARNING';
  
  public const STATE_SUSPENDED = 'SUSPENDED';
  
  public const STATE_APPEAL_APPROVED = 'APPEAL_APPROVED';
  
  public const STATE_APPEAL_SUBMITTED = 'APPEAL_SUBMITTED';
  protected $collection_key = 'suspensionDetails';
  
  public $appealWindow;
  
  public $state;
  protected $suspensionDetailsType = AccountSuspensionDetails::class;
  protected $suspensionDetailsDataType = 'array';

  
  public function setAppealWindow($appealWindow)
  {
    $this->appealWindow = $appealWindow;
  }
  
  public function getAppealWindow()
  {
    return $this->appealWindow;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSuspensionDetails($suspensionDetails)
  {
    $this->suspensionDetails = $suspensionDetails;
  }
  
  public function getSuspensionDetails()
  {
    return $this->suspensionDetails;
  }
}


class_alias(AccountSuspensionWarning::class, 'Google_Service_AlertCenter_AccountSuspensionWarning');
