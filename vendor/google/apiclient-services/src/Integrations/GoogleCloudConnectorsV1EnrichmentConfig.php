<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1EnrichmentConfig extends \Google\Model
{
  
  public $appendAcl;

  
  public function setAppendAcl($appendAcl)
  {
    $this->appendAcl = $appendAcl;
  }
  
  public function getAppendAcl()
  {
    return $this->appendAcl;
  }
}


class_alias(GoogleCloudConnectorsV1EnrichmentConfig::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1EnrichmentConfig');
