<?php


namespace Google\Service\ToolResults;

class IosTest extends \Google\Model
{
  protected $iosAppInfoType = IosAppInfo::class;
  protected $iosAppInfoDataType = '';
  protected $iosRoboTestType = IosRoboTest::class;
  protected $iosRoboTestDataType = '';
  protected $iosTestLoopType = IosTestLoop::class;
  protected $iosTestLoopDataType = '';
  protected $iosXcTestType = IosXcTest::class;
  protected $iosXcTestDataType = '';
  protected $testTimeoutType = Duration::class;
  protected $testTimeoutDataType = '';

  
  public function setIosAppInfo(IosAppInfo $iosAppInfo)
  {
    $this->iosAppInfo = $iosAppInfo;
  }
  
  public function getIosAppInfo()
  {
    return $this->iosAppInfo;
  }
  
  public function setIosRoboTest(IosRoboTest $iosRoboTest)
  {
    $this->iosRoboTest = $iosRoboTest;
  }
  
  public function getIosRoboTest()
  {
    return $this->iosRoboTest;
  }
  
  public function setIosTestLoop(IosTestLoop $iosTestLoop)
  {
    $this->iosTestLoop = $iosTestLoop;
  }
  
  public function getIosTestLoop()
  {
    return $this->iosTestLoop;
  }
  
  public function setIosXcTest(IosXcTest $iosXcTest)
  {
    $this->iosXcTest = $iosXcTest;
  }
  
  public function getIosXcTest()
  {
    return $this->iosXcTest;
  }
  
  public function setTestTimeout(Duration $testTimeout)
  {
    $this->testTimeout = $testTimeout;
  }
  
  public function getTestTimeout()
  {
    return $this->testTimeout;
  }
}


class_alias(IosTest::class, 'Google_Service_ToolResults_IosTest');
