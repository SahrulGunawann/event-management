<?php


namespace Google\Service\AndroidPublisher;

class ApksAddExternallyHostedRequest extends \Google\Model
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


class_alias(ApksAddExternallyHostedRequest::class, 'Google_Service_AndroidPublisher_ApksAddExternallyHostedRequest');
