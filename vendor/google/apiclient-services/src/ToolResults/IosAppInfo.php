<?php


namespace Google\Service\ToolResults;

class IosAppInfo extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(IosAppInfo::class, 'Google_Service_ToolResults_IosAppInfo');
