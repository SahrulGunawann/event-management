<?php


namespace Google\Service\CloudSearch;

class ConsentedAppUnfurlMetadata extends \Google\Model
{
  protected $clientSpecifiedAppIdType = UserId::class;
  protected $clientSpecifiedAppIdDataType = '';

  
  public function setClientSpecifiedAppId(UserId $clientSpecifiedAppId)
  {
    $this->clientSpecifiedAppId = $clientSpecifiedAppId;
  }
  
  public function getClientSpecifiedAppId()
  {
    return $this->clientSpecifiedAppId;
  }
}


class_alias(ConsentedAppUnfurlMetadata::class, 'Google_Service_CloudSearch_ConsentedAppUnfurlMetadata');
