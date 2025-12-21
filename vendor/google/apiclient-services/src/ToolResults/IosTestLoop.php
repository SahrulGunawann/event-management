<?php


namespace Google\Service\ToolResults;

class IosTestLoop extends \Google\Model
{
  
  public $bundleId;

  
  public function setBundleId($bundleId)
  {
    $this->bundleId = $bundleId;
  }
  
  public function getBundleId()
  {
    return $this->bundleId;
  }
}


class_alias(IosTestLoop::class, 'Google_Service_ToolResults_IosTestLoop');
