<?php


namespace Google\Service\SearchConsole;

class MobileFriendlyIssue extends \Google\Model
{
  
  public const RULE_MOBILE_FRIENDLY_RULE_UNSPECIFIED = 'MOBILE_FRIENDLY_RULE_UNSPECIFIED';
  
  public const RULE_USES_INCOMPATIBLE_PLUGINS = 'USES_INCOMPATIBLE_PLUGINS';
  
  public const RULE_CONFIGURE_VIEWPORT = 'CONFIGURE_VIEWPORT';
  
  public const RULE_FIXED_WIDTH_VIEWPORT = 'FIXED_WIDTH_VIEWPORT';
  
  public const RULE_SIZE_CONTENT_TO_VIEWPORT = 'SIZE_CONTENT_TO_VIEWPORT';
  
  public const RULE_USE_LEGIBLE_FONT_SIZES = 'USE_LEGIBLE_FONT_SIZES';
  
  public const RULE_TAP_TARGETS_TOO_CLOSE = 'TAP_TARGETS_TOO_CLOSE';
  
  public $rule;

  
  public function setRule($rule)
  {
    $this->rule = $rule;
  }
  
  public function getRule()
  {
    return $this->rule;
  }
}


class_alias(MobileFriendlyIssue::class, 'Google_Service_SearchConsole_MobileFriendlyIssue');
