<?php


namespace Google\Service\Container;

class CheckAutopilotCompatibilityResponse extends \Google\Collection
{
  protected $collection_key = 'issues';
  protected $issuesType = AutopilotCompatibilityIssue::class;
  protected $issuesDataType = 'array';
  
  public $summary;

  
  public function setIssues($issues)
  {
    $this->issues = $issues;
  }
  
  public function getIssues()
  {
    return $this->issues;
  }
  
  public function setSummary($summary)
  {
    $this->summary = $summary;
  }
  
  public function getSummary()
  {
    return $this->summary;
  }
}


class_alias(CheckAutopilotCompatibilityResponse::class, 'Google_Service_Container_CheckAutopilotCompatibilityResponse');
