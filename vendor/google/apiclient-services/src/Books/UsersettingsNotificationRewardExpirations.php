<?php


namespace Google\Service\Books;

class UsersettingsNotificationRewardExpirations extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "optedState" => "opted_state",
  ];
  
  public $optedState;

  
  public function setOptedState($optedState)
  {
    $this->optedState = $optedState;
  }
  
  public function getOptedState()
  {
    return $this->optedState;
  }
}


class_alias(UsersettingsNotificationRewardExpirations::class, 'Google_Service_Books_UsersettingsNotificationRewardExpirations');
