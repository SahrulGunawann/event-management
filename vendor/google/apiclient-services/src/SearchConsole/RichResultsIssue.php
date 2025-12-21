<?php


namespace Google\Service\SearchConsole;

class RichResultsIssue extends \Google\Model
{
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_WARNING = 'WARNING';
  
  public const SEVERITY_ERROR = 'ERROR';
  
  public $issueMessage;
  
  public $severity;

  
  public function setIssueMessage($issueMessage)
  {
    $this->issueMessage = $issueMessage;
  }
  
  public function getIssueMessage()
  {
    return $this->issueMessage;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
}


class_alias(RichResultsIssue::class, 'Google_Service_SearchConsole_RichResultsIssue');
