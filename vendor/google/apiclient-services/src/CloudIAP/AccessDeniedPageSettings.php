<?php


namespace Google\Service\CloudIAP;

class AccessDeniedPageSettings extends \Google\Model
{
  
  public $accessDeniedPageUri;
  
  public $generateTroubleshootingUri;
  
  public $remediationTokenGenerationEnabled;

  
  public function setAccessDeniedPageUri($accessDeniedPageUri)
  {
    $this->accessDeniedPageUri = $accessDeniedPageUri;
  }
  
  public function getAccessDeniedPageUri()
  {
    return $this->accessDeniedPageUri;
  }
  
  public function setGenerateTroubleshootingUri($generateTroubleshootingUri)
  {
    $this->generateTroubleshootingUri = $generateTroubleshootingUri;
  }
  
  public function getGenerateTroubleshootingUri()
  {
    return $this->generateTroubleshootingUri;
  }
  
  public function setRemediationTokenGenerationEnabled($remediationTokenGenerationEnabled)
  {
    $this->remediationTokenGenerationEnabled = $remediationTokenGenerationEnabled;
  }
  
  public function getRemediationTokenGenerationEnabled()
  {
    return $this->remediationTokenGenerationEnabled;
  }
}


class_alias(AccessDeniedPageSettings::class, 'Google_Service_CloudIAP_AccessDeniedPageSettings');
