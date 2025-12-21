<?php


namespace Google\Service\AndroidPublisher;

class ApksAddExternallyHostedResponse extends \Google\Model
{
  protected $externallyHostedApkType = ExternallyHostedApk::class;
  protected $externallyHostedApkDataType = '';

  
  public function setExternallyHostedApk(ExternallyHostedApk $externallyHostedApk)
  {
    $this->externallyHostedApk = $externallyHostedApk;
  }
  
  public function getExternallyHostedApk()
  {
    return $this->externallyHostedApk;
  }
}


class_alias(ApksAddExternallyHostedResponse::class, 'Google_Service_AndroidPublisher_ApksAddExternallyHostedResponse');
