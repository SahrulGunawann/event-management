<?php


namespace Google\Service\SearchConsole;

class MobileUsabilityInspectionResult extends \Google\Collection
{
  
  public const VERDICT_VERDICT_UNSPECIFIED = 'VERDICT_UNSPECIFIED';
  
  public const VERDICT_PASS = 'PASS';
  
  public const VERDICT_PARTIAL = 'PARTIAL';
  
  public const VERDICT_FAIL = 'FAIL';
  
  public const VERDICT_NEUTRAL = 'NEUTRAL';
  protected $collection_key = 'issues';
  protected $issuesType = MobileUsabilityIssue::class;
  protected $issuesDataType = 'array';
  
  public $verdict;

  
  public function setIssues($issues)
  {
    $this->issues = $issues;
  }
  
  public function getIssues()
  {
    return $this->issues;
  }
  
  public function setVerdict($verdict)
  {
    $this->verdict = $verdict;
  }
  
  public function getVerdict()
  {
    return $this->verdict;
  }
}


class_alias(MobileUsabilityInspectionResult::class, 'Google_Service_SearchConsole_MobileUsabilityInspectionResult');
