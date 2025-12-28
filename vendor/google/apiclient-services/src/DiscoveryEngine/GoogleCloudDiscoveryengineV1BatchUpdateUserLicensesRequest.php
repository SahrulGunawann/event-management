<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1BatchUpdateUserLicensesRequest extends \Google\Model
{
  
  public $deleteUnassignedUserLicenses;
  protected $inlineSourceType = GoogleCloudDiscoveryengineV1BatchUpdateUserLicensesRequestInlineSource::class;
  protected $inlineSourceDataType = '';

  
  public function setDeleteUnassignedUserLicenses($deleteUnassignedUserLicenses)
  {
    $this->deleteUnassignedUserLicenses = $deleteUnassignedUserLicenses;
  }
  
  public function getDeleteUnassignedUserLicenses()
  {
    return $this->deleteUnassignedUserLicenses;
  }
  
  public function setInlineSource(GoogleCloudDiscoveryengineV1BatchUpdateUserLicensesRequestInlineSource $inlineSource)
  {
    $this->inlineSource = $inlineSource;
  }
  
  public function getInlineSource()
  {
    return $this->inlineSource;
  }
}


class_alias(GoogleCloudDiscoveryengineV1BatchUpdateUserLicensesRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1BatchUpdateUserLicensesRequest');
