<?php


namespace Google\Service\SearchConsole;

class TestStatus extends \Google\Model
{
  
  public const STATUS_TEST_STATUS_UNSPECIFIED = 'TEST_STATUS_UNSPECIFIED';
  
  public const STATUS_COMPLETE = 'COMPLETE';
  
  public const STATUS_INTERNAL_ERROR = 'INTERNAL_ERROR';
  
  public const STATUS_PAGE_UNREACHABLE = 'PAGE_UNREACHABLE';
  
  public $details;
  
  public $status;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(TestStatus::class, 'Google_Service_SearchConsole_TestStatus');
