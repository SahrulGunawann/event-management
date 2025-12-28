<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1LintResponse extends \Google\Collection
{
  
  public const LINTER_LINTER_UNSPECIFIED = 'LINTER_UNSPECIFIED';
  
  public const LINTER_SPECTRAL = 'SPECTRAL';
  
  public const LINTER_OTHER = 'OTHER';
  
  public const STATE_LINT_STATE_UNSPECIFIED = 'LINT_STATE_UNSPECIFIED';
  
  public const STATE_LINT_STATE_SUCCESS = 'LINT_STATE_SUCCESS';
  
  public const STATE_LINT_STATE_ERROR = 'LINT_STATE_ERROR';
  protected $collection_key = 'summary';
  
  public $createTime;
  protected $issuesType = GoogleCloudApihubV1Issue::class;
  protected $issuesDataType = 'array';
  
  public $linter;
  
  public $source;
  
  public $state;
  protected $summaryType = GoogleCloudApihubV1SummaryEntry::class;
  protected $summaryDataType = 'array';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setIssues($issues)
  {
    $this->issues = $issues;
  }
  
  public function getIssues()
  {
    return $this->issues;
  }
  
  public function setLinter($linter)
  {
    $this->linter = $linter;
  }
  
  public function getLinter()
  {
    return $this->linter;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(GoogleCloudApihubV1LintResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1LintResponse');
