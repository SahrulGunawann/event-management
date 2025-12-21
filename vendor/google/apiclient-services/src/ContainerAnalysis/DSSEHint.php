<?php


namespace Google\Service\ContainerAnalysis;

class DSSEHint extends \Google\Model
{
  
  public $humanReadableName;

  
  public function setHumanReadableName($humanReadableName)
  {
    $this->humanReadableName = $humanReadableName;
  }
  
  public function getHumanReadableName()
  {
    return $this->humanReadableName;
  }
}


class_alias(DSSEHint::class, 'Google_Service_ContainerAnalysis_DSSEHint');
