<?php


namespace Google\Service\Walletobjects;

class ModuleViewConstraints extends \Google\Model
{
  protected $displayIntervalType = TimeInterval::class;
  protected $displayIntervalDataType = '';

  
  public function setDisplayInterval(TimeInterval $displayInterval)
  {
    $this->displayInterval = $displayInterval;
  }
  
  public function getDisplayInterval()
  {
    return $this->displayInterval;
  }
}


class_alias(ModuleViewConstraints::class, 'Google_Service_Walletobjects_ModuleViewConstraints');
