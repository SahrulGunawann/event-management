<?php


namespace Google\Service\Books;

class UsersettingsNotificationMoreFromSeries extends \Google\Model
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


class_alias(UsersettingsNotificationMoreFromSeries::class, 'Google_Service_Books_UsersettingsNotificationMoreFromSeries');
