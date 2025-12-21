<?php


namespace Google\Service\CloudFunctions;

class SetupFunctionUpgradeConfigRequest extends \Google\Model
{
  
  public $triggerServiceAccount;

  
  public function setTriggerServiceAccount($triggerServiceAccount)
  {
    $this->triggerServiceAccount = $triggerServiceAccount;
  }
  
  public function getTriggerServiceAccount()
  {
    return $this->triggerServiceAccount;
  }
}


class_alias(SetupFunctionUpgradeConfigRequest::class, 'Google_Service_CloudFunctions_SetupFunctionUpgradeConfigRequest');
