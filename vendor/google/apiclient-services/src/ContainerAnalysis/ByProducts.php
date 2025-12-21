<?php


namespace Google\Service\ContainerAnalysis;

class ByProducts extends \Google\Model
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


class_alias(ByProducts::class, 'Google_Service_ContainerAnalysis_ByProducts');
