<?php


namespace Google\Service\ShoppingContent;

class AccountIssueImpact extends \Google\Collection
{
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_ERROR = 'ERROR';
  
  public const SEVERITY_WARNING = 'WARNING';
  
  public const SEVERITY_INFO = 'INFO';
  protected $collection_key = 'breakdowns';
  protected $breakdownsType = Breakdown::class;
  protected $breakdownsDataType = 'array';
  
  public $message;
  
  public $severity;

  
  public function setBreakdowns($breakdowns)
  {
    $this->breakdowns = $breakdowns;
  }
  
  public function getBreakdowns()
  {
    return $this->breakdowns;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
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


class_alias(AccountIssueImpact::class, 'Google_Service_ShoppingContent_AccountIssueImpact');
