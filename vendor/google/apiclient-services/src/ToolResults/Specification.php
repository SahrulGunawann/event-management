<?php


namespace Google\Service\ToolResults;

class Specification extends \Google\Model
{
  protected $androidTestType = AndroidTest::class;
  protected $androidTestDataType = '';
  protected $iosTestType = IosTest::class;
  protected $iosTestDataType = '';

  
  public function setAndroidTest(AndroidTest $androidTest)
  {
    $this->androidTest = $androidTest;
  }
  
  public function getAndroidTest()
  {
    return $this->androidTest;
  }
  
  public function setIosTest(IosTest $iosTest)
  {
    $this->iosTest = $iosTest;
  }
  
  public function getIosTest()
  {
    return $this->iosTest;
  }
}


class_alias(Specification::class, 'Google_Service_ToolResults_Specification');
