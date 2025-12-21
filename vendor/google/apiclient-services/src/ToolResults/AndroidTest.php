<?php


namespace Google\Service\ToolResults;

class AndroidTest extends \Google\Model
{
  protected $androidAppInfoType = AndroidAppInfo::class;
  protected $androidAppInfoDataType = '';
  protected $androidInstrumentationTestType = AndroidInstrumentationTest::class;
  protected $androidInstrumentationTestDataType = '';
  protected $androidRoboTestType = AndroidRoboTest::class;
  protected $androidRoboTestDataType = '';
  protected $androidTestLoopType = AndroidTestLoop::class;
  protected $androidTestLoopDataType = '';
  protected $testTimeoutType = Duration::class;
  protected $testTimeoutDataType = '';

  
  public function setAndroidAppInfo(AndroidAppInfo $androidAppInfo)
  {
    $this->androidAppInfo = $androidAppInfo;
  }
  
  public function getAndroidAppInfo()
  {
    return $this->androidAppInfo;
  }
  
  public function setAndroidInstrumentationTest(AndroidInstrumentationTest $androidInstrumentationTest)
  {
    $this->androidInstrumentationTest = $androidInstrumentationTest;
  }
  
  public function getAndroidInstrumentationTest()
  {
    return $this->androidInstrumentationTest;
  }
  
  public function setAndroidRoboTest(AndroidRoboTest $androidRoboTest)
  {
    $this->androidRoboTest = $androidRoboTest;
  }
  
  public function getAndroidRoboTest()
  {
    return $this->androidRoboTest;
  }
  
  public function setAndroidTestLoop(AndroidTestLoop $androidTestLoop)
  {
    $this->androidTestLoop = $androidTestLoop;
  }
  
  public function getAndroidTestLoop()
  {
    return $this->androidTestLoop;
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


class_alias(AndroidTest::class, 'Google_Service_ToolResults_AndroidTest');
