<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaListSuspensionsResponse extends \Google\Collection
{
  protected $collection_key = 'suspensions';
  
  public $nextPageToken;
  protected $suspensionsType = GoogleCloudIntegrationsV1alphaSuspension::class;
  protected $suspensionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSuspensions($suspensions)
  {
    $this->suspensions = $suspensions;
  }
  
  public function getSuspensions()
  {
    return $this->suspensions;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaListSuspensionsResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaListSuspensionsResponse');
