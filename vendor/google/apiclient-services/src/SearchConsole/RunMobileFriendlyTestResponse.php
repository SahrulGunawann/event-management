<?php


namespace Google\Service\SearchConsole;

class RunMobileFriendlyTestResponse extends \Google\Collection
{
  
  public const MOBILE_FRIENDLINESS_MOBILE_FRIENDLY_TEST_RESULT_UNSPECIFIED = 'MOBILE_FRIENDLY_TEST_RESULT_UNSPECIFIED';
  
  public const MOBILE_FRIENDLINESS_MOBILE_FRIENDLY = 'MOBILE_FRIENDLY';
  
  public const MOBILE_FRIENDLINESS_NOT_MOBILE_FRIENDLY = 'NOT_MOBILE_FRIENDLY';
  protected $collection_key = 'resourceIssues';
  
  public $mobileFriendliness;
  protected $mobileFriendlyIssuesType = MobileFriendlyIssue::class;
  protected $mobileFriendlyIssuesDataType = 'array';
  protected $resourceIssuesType = ResourceIssue::class;
  protected $resourceIssuesDataType = 'array';
  protected $screenshotType = Image::class;
  protected $screenshotDataType = '';
  protected $testStatusType = TestStatus::class;
  protected $testStatusDataType = '';

  
  public function setMobileFriendliness($mobileFriendliness)
  {
    $this->mobileFriendliness = $mobileFriendliness;
  }
  
  public function getMobileFriendliness()
  {
    return $this->mobileFriendliness;
  }
  
  public function setMobileFriendlyIssues($mobileFriendlyIssues)
  {
    $this->mobileFriendlyIssues = $mobileFriendlyIssues;
  }
  
  public function getMobileFriendlyIssues()
  {
    return $this->mobileFriendlyIssues;
  }
  
  public function setResourceIssues($resourceIssues)
  {
    $this->resourceIssues = $resourceIssues;
  }
  
  public function getResourceIssues()
  {
    return $this->resourceIssues;
  }
  
  public function setScreenshot(Image $screenshot)
  {
    $this->screenshot = $screenshot;
  }
  
  public function getScreenshot()
  {
    return $this->screenshot;
  }
  
  public function setTestStatus(TestStatus $testStatus)
  {
    $this->testStatus = $testStatus;
  }
  
  public function getTestStatus()
  {
    return $this->testStatus;
  }
}


class_alias(RunMobileFriendlyTestResponse::class, 'Google_Service_SearchConsole_RunMobileFriendlyTestResponse');
