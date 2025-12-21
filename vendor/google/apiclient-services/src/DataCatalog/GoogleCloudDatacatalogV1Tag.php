<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1Tag extends \Google\Model
{
  
  public const DATAPLEX_TRANSFER_STATUS_DATAPLEX_TRANSFER_STATUS_UNSPECIFIED = 'DATAPLEX_TRANSFER_STATUS_UNSPECIFIED';
  
  public const DATAPLEX_TRANSFER_STATUS_MIGRATED = 'MIGRATED';
  
  public const DATAPLEX_TRANSFER_STATUS_TRANSFERRED = 'TRANSFERRED';
  
  public $column;
  
  public $dataplexTransferStatus;
  protected $fieldsType = GoogleCloudDatacatalogV1TagField::class;
  protected $fieldsDataType = 'map';
  
  public $name;
  
  public $template;
  
  public $templateDisplayName;

  
  public function setColumn($column)
  {
    $this->column = $column;
  }
  
  public function getColumn()
  {
    return $this->column;
  }
  
  public function setDataplexTransferStatus($dataplexTransferStatus)
  {
    $this->dataplexTransferStatus = $dataplexTransferStatus;
  }
  
  public function getDataplexTransferStatus()
  {
    return $this->dataplexTransferStatus;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTemplate($template)
  {
    $this->template = $template;
  }
  
  public function getTemplate()
  {
    return $this->template;
  }
  
  public function setTemplateDisplayName($templateDisplayName)
  {
    $this->templateDisplayName = $templateDisplayName;
  }
  
  public function getTemplateDisplayName()
  {
    return $this->templateDisplayName;
  }
}


class_alias(GoogleCloudDatacatalogV1Tag::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1Tag');
