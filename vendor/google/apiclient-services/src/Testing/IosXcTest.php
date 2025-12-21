<?php


namespace Google\Service\Testing;

class IosXcTest extends \Google\Model
{
  
  public $appBundleId;
  
  public $testSpecialEntitlements;
  protected $testsZipType = FileReference::class;
  protected $testsZipDataType = '';
  
  public $xcodeVersion;
  protected $xctestrunType = FileReference::class;
  protected $xctestrunDataType = '';

  
  public function setAppBundleId($appBundleId)
  {
    $this->appBundleId = $appBundleId;
  }
  
  public function getAppBundleId()
  {
    return $this->appBundleId;
  }
  
  public function setTestSpecialEntitlements($testSpecialEntitlements)
  {
    $this->testSpecialEntitlements = $testSpecialEntitlements;
  }
  
  public function getTestSpecialEntitlements()
  {
    return $this->testSpecialEntitlements;
  }
  
  public function setTestsZip(FileReference $testsZip)
  {
    $this->testsZip = $testsZip;
  }
  
  public function getTestsZip()
  {
    return $this->testsZip;
  }
  
  public function setXcodeVersion($xcodeVersion)
  {
    $this->xcodeVersion = $xcodeVersion;
  }
  
  public function getXcodeVersion()
  {
    return $this->xcodeVersion;
  }
  
  public function setXctestrun(FileReference $xctestrun)
  {
    $this->xctestrun = $xctestrun;
  }
  
  public function getXctestrun()
  {
    return $this->xctestrun;
  }
}


class_alias(IosXcTest::class, 'Google_Service_Testing_IosXcTest');
