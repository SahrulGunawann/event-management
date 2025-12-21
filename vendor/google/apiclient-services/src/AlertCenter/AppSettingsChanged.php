<?php


namespace Google\Service\AlertCenter;

class AppSettingsChanged extends \Google\Model
{
  
  public $alertDetails;
  
  public $name;

  
  public function setAlertDetails($alertDetails)
  {
    $this->alertDetails = $alertDetails;
  }
  
  public function getAlertDetails()
  {
    return $this->alertDetails;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(AppSettingsChanged::class, 'Google_Service_AlertCenter_AppSettingsChanged');
