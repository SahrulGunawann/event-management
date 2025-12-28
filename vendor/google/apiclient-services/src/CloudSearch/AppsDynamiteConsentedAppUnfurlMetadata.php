<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteConsentedAppUnfurlMetadata extends \Google\Model
{
  protected $clientSpecifiedAppIdType = AppsDynamiteUserId::class;
  protected $clientSpecifiedAppIdDataType = '';

  
  public function setClientSpecifiedAppId(AppsDynamiteUserId $clientSpecifiedAppId)
  {
    $this->clientSpecifiedAppId = $clientSpecifiedAppId;
  }
  
  public function getClientSpecifiedAppId()
  {
    return $this->clientSpecifiedAppId;
  }
}


class_alias(AppsDynamiteConsentedAppUnfurlMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteConsentedAppUnfurlMetadata');
