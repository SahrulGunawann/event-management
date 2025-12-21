<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PostStartupScriptConfig extends \Google\Model
{
  
  public const POST_STARTUP_SCRIPT_BEHAVIOR_POST_STARTUP_SCRIPT_BEHAVIOR_UNSPECIFIED = 'POST_STARTUP_SCRIPT_BEHAVIOR_UNSPECIFIED';
  
  public const POST_STARTUP_SCRIPT_BEHAVIOR_RUN_ONCE = 'RUN_ONCE';
  
  public const POST_STARTUP_SCRIPT_BEHAVIOR_RUN_EVERY_START = 'RUN_EVERY_START';
  
  public const POST_STARTUP_SCRIPT_BEHAVIOR_DOWNLOAD_AND_RUN_EVERY_START = 'DOWNLOAD_AND_RUN_EVERY_START';
  
  public $postStartupScript;
  
  public $postStartupScriptBehavior;
  
  public $postStartupScriptUrl;

  
  public function setPostStartupScript($postStartupScript)
  {
    $this->postStartupScript = $postStartupScript;
  }
  
  public function getPostStartupScript()
  {
    return $this->postStartupScript;
  }
  
  public function setPostStartupScriptBehavior($postStartupScriptBehavior)
  {
    $this->postStartupScriptBehavior = $postStartupScriptBehavior;
  }
  
  public function getPostStartupScriptBehavior()
  {
    return $this->postStartupScriptBehavior;
  }
  
  public function setPostStartupScriptUrl($postStartupScriptUrl)
  {
    $this->postStartupScriptUrl = $postStartupScriptUrl;
  }
  
  public function getPostStartupScriptUrl()
  {
    return $this->postStartupScriptUrl;
  }
}


class_alias(GoogleCloudAiplatformV1PostStartupScriptConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PostStartupScriptConfig');
