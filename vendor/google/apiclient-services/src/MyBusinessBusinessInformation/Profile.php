<?php


namespace Google\Service\MyBusinessBusinessInformation;

class Profile extends \Google\Model
{
  
  public $description;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
}


class_alias(Profile::class, 'Google_Service_MyBusinessBusinessInformation_Profile');
