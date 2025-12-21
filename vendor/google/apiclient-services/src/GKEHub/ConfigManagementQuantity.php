<?php


namespace Google\Service\GKEHub;

class ConfigManagementQuantity extends \Google\Model
{
  public $string;

  public function setString($string)
  {
    $this->string = $string;
  }
  public function getString()
  {
    return $this->string;
  }
}


class_alias(ConfigManagementQuantity::class, 'Google_Service_GKEHub_ConfigManagementQuantity');
