<?php


namespace Google\Service\Testing;

class TestSpecification extends \Google\Model
{
  protected $androidInstrumentationTestType = AndroidInstrumentationTest::class;
  protected $androidInstrumentationTestDataType = '';
  protected $androidRoboTestType = AndroidRoboTest::class;
  protected $androidRoboTestDataType = '';
  protected $androidTestLoopType = AndroidTestLoop::class;
  protected $androidTestLoopDataType = '';
  
  public $disablePerformanceMetrics;
  
  public $disableVideoRecording;
  protected $iosRoboTestType = IosRoboTest::class;
  protected $iosRoboTestDataType = '';
  protected $iosTestLoopType = IosTestLoop::class;
  protected $iosTestLoopDataType = '';
  protected $iosTestSetupType = IosTestSetup::class;
  protected $iosTestSetupDataType = '';
  protected $iosXcTestType = IosXcTest::class;
  protected $iosXcTestDataType = '';
  protected $testSetupType = TestSetup::class;
  protected $testSetupDataType = '';
  
  public $testTimeout;

  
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
  
  public function setDisablePerformanceMetrics($disablePerformanceMetrics)
  {
    $this->disablePerformanceMetrics = $disablePerformanceMetrics;
  }
  
  public function getDisablePerformanceMetrics()
  {
    return $this->disablePerformanceMetrics;
  }
  
  public function setDisableVideoRecording($disableVideoRecording)
  {
    $this->disableVideoRecording = $disableVideoRecording;
  }
  
  public function getDisableVideoRecording()
  {
    return $this->disableVideoRecording;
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
  
  public function setIosTestSetup(IosTestSetup $iosTestSetup)
  {
    $this->iosTestSetup = $iosTestSetup;
  }
  
  public function getIosTestSetup()
  {
    return $this->iosTestSetup;
  }
  
  public function setIosXcTest(IosXcTest $iosXcTest)
  {
    $this->iosXcTest = $iosXcTest;
  }
  
  public function getIosXcTest()
  {
    return $this->iosXcTest;
  }
  
  public function setTestSetup(TestSetup $testSetup)
  {
    $this->testSetup = $testSetup;
  }
  
  public function getTestSetup()
  {
    return $this->testSetup;
  }
  
  public function setTestTimeout($testTimeout)
  {
    $this->testTimeout = $testTimeout;
  }
  
  public function getTestTimeout()
  {
    return $this->testTimeout;
  }
}


class_alias(TestSpecification::class, 'Google_Service_Testing_TestSpecification');
