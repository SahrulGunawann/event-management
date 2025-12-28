<?php


namespace Google\Service\ToolResults;

class History extends \Google\Model
{
  public const TEST_PLATFORM_unknownPlatform = 'unknownPlatform';
  public const TEST_PLATFORM_android = 'android';
  public const TEST_PLATFORM_ios = 'ios';
  
  public $displayName;
  
  public $historyId;
  
  public $name;
  
  public $testPlatform;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setHistoryId($historyId)
  {
    $this->historyId = $historyId;
  }
  
  public function getHistoryId()
  {
    return $this->historyId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTestPlatform($testPlatform)
  {
    $this->testPlatform = $testPlatform;
  }
  
  public function getTestPlatform()
  {
    return $this->testPlatform;
  }
}


class_alias(History::class, 'Google_Service_ToolResults_History');
