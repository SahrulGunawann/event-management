<?php


namespace Google\Service\ToolResults;

class IosXcTest extends \Google\Model
{
  
  public $bundleId;
  
  public $xcodeVersion;

  
  public function setBundleId($bundleId)
  {
    $this->bundleId = $bundleId;
  }
  
  public function getBundleId()
  {
    return $this->bundleId;
  }
  
  public function setXcodeVersion($xcodeVersion)
  {
    $this->xcodeVersion = $xcodeVersion;
  }
  
  public function getXcodeVersion()
  {
    return $this->xcodeVersion;
  }
}


class_alias(IosXcTest::class, 'Google_Service_ToolResults_IosXcTest');
