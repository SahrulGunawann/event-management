<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaSuspensionAudit extends \Google\Model
{
  
  public $resolveTime;
  
  public $resolver;

  
  public function setResolveTime($resolveTime)
  {
    $this->resolveTime = $resolveTime;
  }
  
  public function getResolveTime()
  {
    return $this->resolveTime;
  }
  
  public function setResolver($resolver)
  {
    $this->resolver = $resolver;
  }
  
  public function getResolver()
  {
    return $this->resolver;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaSuspensionAudit::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaSuspensionAudit');
