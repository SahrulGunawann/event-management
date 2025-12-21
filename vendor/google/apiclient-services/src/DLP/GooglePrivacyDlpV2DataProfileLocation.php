<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DataProfileLocation extends \Google\Model
{
  
  public $folderId;
  
  public $organizationId;

  
  public function setFolderId($folderId)
  {
    $this->folderId = $folderId;
  }
  
  public function getFolderId()
  {
    return $this->folderId;
  }
  
  public function setOrganizationId($organizationId)
  {
    $this->organizationId = $organizationId;
  }
  
  public function getOrganizationId()
  {
    return $this->organizationId;
  }
}


class_alias(GooglePrivacyDlpV2DataProfileLocation::class, 'Google_Service_DLP_GooglePrivacyDlpV2DataProfileLocation');
