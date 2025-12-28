<?php


namespace Google\Service\ContainerAnalysis;

class Environment extends \Google\Model
{
  public $customValues;

  public function setCustomValues($customValues)
  {
    $this->customValues = $customValues;
  }
  public function getCustomValues()
  {
    return $this->customValues;
  }
}


class_alias(Environment::class, 'Google_Service_ContainerAnalysis_Environment');
