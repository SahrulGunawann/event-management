<?php


namespace Google\Service\ContainerAnalysis;

class Hint extends \Google\Model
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


class_alias(Hint::class, 'Google_Service_ContainerAnalysis_Hint');
