<?php


namespace Google\Service\SearchConsole;

class MobileUsabilityIssue extends \Google\Model
{
  
  public const ISSUE_TYPE_MOBILE_USABILITY_ISSUE_TYPE_UNSPECIFIED = 'MOBILE_USABILITY_ISSUE_TYPE_UNSPECIFIED';
  
  public const ISSUE_TYPE_USES_INCOMPATIBLE_PLUGINS = 'USES_INCOMPATIBLE_PLUGINS';
  
  public const ISSUE_TYPE_CONFIGURE_VIEWPORT = 'CONFIGURE_VIEWPORT';
  
  public const ISSUE_TYPE_FIXED_WIDTH_VIEWPORT = 'FIXED_WIDTH_VIEWPORT';
  
  public const ISSUE_TYPE_SIZE_CONTENT_TO_VIEWPORT = 'SIZE_CONTENT_TO_VIEWPORT';
  
  public const ISSUE_TYPE_USE_LEGIBLE_FONT_SIZES = 'USE_LEGIBLE_FONT_SIZES';
  
  public const ISSUE_TYPE_TAP_TARGETS_TOO_CLOSE = 'TAP_TARGETS_TOO_CLOSE';
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_WARNING = 'WARNING';
  
  public const SEVERITY_ERROR = 'ERROR';
  
  public $issueType;
  
  public $message;
  
  public $severity;

  
  public function setIssueType($issueType)
  {
    $this->issueType = $issueType;
  }
  
  public function getIssueType()
  {
    return $this->issueType;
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


class_alias(MobileUsabilityIssue::class, 'Google_Service_SearchConsole_MobileUsabilityIssue');
