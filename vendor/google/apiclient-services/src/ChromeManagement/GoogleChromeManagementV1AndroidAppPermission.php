<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1AndroidAppPermission extends \Google\Model
{
  
  public $type;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleChromeManagementV1AndroidAppPermission::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1AndroidAppPermission');
