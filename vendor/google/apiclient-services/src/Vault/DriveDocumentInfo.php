<?php


namespace Google\Service\Vault;

class DriveDocumentInfo extends \Google\Model
{
  protected $documentIdsType = DriveDocumentIds::class;
  protected $documentIdsDataType = '';

  
  public function setDocumentIds(DriveDocumentIds $documentIds)
  {
    $this->documentIds = $documentIds;
  }
  
  public function getDocumentIds()
  {
    return $this->documentIds;
  }
}


class_alias(DriveDocumentInfo::class, 'Google_Service_Vault_DriveDocumentInfo');
