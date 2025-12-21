<?php


namespace Google\Service\Config;

class ResourceCAIInfo extends \Google\Model
{
  
  public $fullResourceName;

  
  public function setFullResourceName($fullResourceName)
  {
    $this->fullResourceName = $fullResourceName;
  }
  
  public function getFullResourceName()
  {
    return $this->fullResourceName;
  }
}


class_alias(ResourceCAIInfo::class, 'Google_Service_Config_ResourceCAIInfo');
