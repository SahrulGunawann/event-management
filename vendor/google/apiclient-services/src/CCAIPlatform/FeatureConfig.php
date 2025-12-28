<?php


namespace Google\Service\CCAIPlatform;

class FeatureConfig extends \Google\Model
{
  
  public $agentDesktopEnabled;

  
  public function setAgentDesktopEnabled($agentDesktopEnabled)
  {
    $this->agentDesktopEnabled = $agentDesktopEnabled;
  }
  
  public function getAgentDesktopEnabled()
  {
    return $this->agentDesktopEnabled;
  }
}


class_alias(FeatureConfig::class, 'Google_Service_CCAIPlatform_FeatureConfig');
