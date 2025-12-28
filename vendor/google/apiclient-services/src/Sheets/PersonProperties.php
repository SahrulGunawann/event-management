<?php


namespace Google\Service\Sheets;

class PersonProperties extends \Google\Model
{
  
  public const DISPLAY_FORMAT_DISPLAY_FORMAT_UNSPECIFIED = 'DISPLAY_FORMAT_UNSPECIFIED';
  
  public const DISPLAY_FORMAT_DEFAULT = 'DEFAULT';
  
  public const DISPLAY_FORMAT_LAST_NAME_COMMA_FIRST_NAME = 'LAST_NAME_COMMA_FIRST_NAME';
  
  public const DISPLAY_FORMAT_EMAIL = 'EMAIL';
  
  public $displayFormat;
  
  public $email;

  
  public function setDisplayFormat($displayFormat)
  {
    $this->displayFormat = $displayFormat;
  }
  
  public function getDisplayFormat()
  {
    return $this->displayFormat;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
}


class_alias(PersonProperties::class, 'Google_Service_Sheets_PersonProperties');
