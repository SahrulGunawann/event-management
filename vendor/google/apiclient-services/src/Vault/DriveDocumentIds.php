<?php


namespace Google\Service\Vault;

class DriveDocumentIds extends \Google\Collection
{
  protected $collection_key = 'ids';
  
  public $ids;

  
  public function setIds($ids)
  {
    $this->ids = $ids;
  }
  
  public function getIds()
  {
    return $this->ids;
  }
}


class_alias(DriveDocumentIds::class, 'Google_Service_Vault_DriveDocumentIds');
