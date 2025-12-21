<?php


namespace Google\Service\HangoutsChat;

class CommonEventObject extends \Google\Model
{
  
  public const HOST_APP_UNSPECIFIED_HOST_APP = 'UNSPECIFIED_HOST_APP';
  
  public const HOST_APP_GMAIL = 'GMAIL';
  
  public const HOST_APP_CALENDAR = 'CALENDAR';
  
  public const HOST_APP_DRIVE = 'DRIVE';
  
  public const HOST_APP_DEMO = 'DEMO';
  
  public const HOST_APP_DOCS = 'DOCS';
  
  public const HOST_APP_MEET = 'MEET';
  
  public const HOST_APP_SHEETS = 'SHEETS';
  
  public const HOST_APP_SLIDES = 'SLIDES';
  
  public const HOST_APP_DRAWINGS = 'DRAWINGS';
  
  public const HOST_APP_CHAT = 'CHAT';
  public const PLATFORM_UNKNOWN_PLATFORM = 'UNKNOWN_PLATFORM';
  public const PLATFORM_WEB = 'WEB';
  public const PLATFORM_IOS = 'IOS';
  public const PLATFORM_ANDROID = 'ANDROID';
  protected $formInputsType = Inputs::class;
  protected $formInputsDataType = 'map';
  
  public $hostApp;
  
  public $invokedFunction;
  
  public $parameters;
  
  public $platform;
  protected $timeZoneType = TimeZone::class;
  protected $timeZoneDataType = '';
  
  public $userLocale;

  
  public function setFormInputs($formInputs)
  {
    $this->formInputs = $formInputs;
  }
  
  public function getFormInputs()
  {
    return $this->formInputs;
  }
  
  public function setHostApp($hostApp)
  {
    $this->hostApp = $hostApp;
  }
  
  public function getHostApp()
  {
    return $this->hostApp;
  }
  
  public function setInvokedFunction($invokedFunction)
  {
    $this->invokedFunction = $invokedFunction;
  }
  
  public function getInvokedFunction()
  {
    return $this->invokedFunction;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setPlatform($platform)
  {
    $this->platform = $platform;
  }
  
  public function getPlatform()
  {
    return $this->platform;
  }
  
  public function setTimeZone(TimeZone $timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
  
  public function setUserLocale($userLocale)
  {
    $this->userLocale = $userLocale;
  }
  
  public function getUserLocale()
  {
    return $this->userLocale;
  }
}


class_alias(CommonEventObject::class, 'Google_Service_HangoutsChat_CommonEventObject');
