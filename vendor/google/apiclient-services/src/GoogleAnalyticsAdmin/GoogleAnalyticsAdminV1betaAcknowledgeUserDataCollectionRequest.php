<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaAcknowledgeUserDataCollectionRequest extends \Google\Model
{
  
  public $acknowledgement;

  
  public function setAcknowledgement($acknowledgement)
  {
    $this->acknowledgement = $acknowledgement;
  }
  
  public function getAcknowledgement()
  {
    return $this->acknowledgement;
  }
}


class_alias(GoogleAnalyticsAdminV1betaAcknowledgeUserDataCollectionRequest::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaAcknowledgeUserDataCollectionRequest');
