<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1TagTemplate extends \Google\Model
{
  
  public const DATAPLEX_TRANSFER_STATUS_DATAPLEX_TRANSFER_STATUS_UNSPECIFIED = 'DATAPLEX_TRANSFER_STATUS_UNSPECIFIED';
  
  public const DATAPLEX_TRANSFER_STATUS_MIGRATED = 'MIGRATED';
  
  public const DATAPLEX_TRANSFER_STATUS_TRANSFERRED = 'TRANSFERRED';
  
  public $dataplexTransferStatus;
  
  public $displayName;
  protected $fieldsType = GoogleCloudDatacatalogV1TagTemplateField::class;
  protected $fieldsDataType = 'map';
  
  public $isPubliclyReadable;
  
  public $name;

  
  public function setDataplexTransferStatus($dataplexTransferStatus)
  {
    $this->dataplexTransferStatus = $dataplexTransferStatus;
  }
  
  public function getDataplexTransferStatus()
  {
    return $this->dataplexTransferStatus;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setIsPubliclyReadable($isPubliclyReadable)
  {
    $this->isPubliclyReadable = $isPubliclyReadable;
  }
  
  public function getIsPubliclyReadable()
  {
    return $this->isPubliclyReadable;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudDatacatalogV1TagTemplate::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1TagTemplate');
